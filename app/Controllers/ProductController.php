<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Models\Favorite;
use App\Models\Product;

final class ProductController extends Controller
{
    public function page(): Response
    {
        $model = new Product();
        $products = $model->all();
        $categories = $model->getCategories();
        
        if (empty($categories)) {
            $categories = ['Унісекс'];
        }

        $favoriteIds = [];
        if (Auth::check()) {
            $favoriteIds = (new Favorite())->getUserFavoriteIds(Auth::id());
        }

        return $this->view('modules/catalog', [
            'title' => 'Каталог товарів',
            'products' => $products,
            'categories' => $categories,
            'favoriteIds' => $favoriteIds,
        ]);
    }

    public function show(): Response
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = (new Product())->find($id);

        if ($product === null) {
            return Response::notFound();
        }

        $favoriteIds = [];
        if (Auth::check()) {
            $favoriteIds = (new Favorite())->getUserFavoriteIds(Auth::id());
        }

        return $this->view('modules/product', [
            'title' => $product['name'],
            'product' => $product,
            'favoriteIds' => $favoriteIds,
        ]);
    }

    public function index(): Response
    {
        $limit = (int) ($_GET['limit'] ?? 20);
        $offset = (int) ($_GET['offset'] ?? 0);
        
        $filters = [
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'sale' => !empty($_GET['sale']),
            'category' => $_GET['category'] ?? null,
        ];

        $model = new Product();
        $items = $model->all($limit, $offset, $filters);

        $favoriteIds = [];
        if (Auth::check()) {
            $favoriteIds = (new Favorite())->getUserFavoriteIds(Auth::id());
        }

        return $this->json([
            'ok' => true,
            'items' => $items,
            'total' => $model->count($filters),
            'limit' => $limit,
            'offset' => $offset,
            'favoriteIds' => $favoriteIds,
        ]);
    }

    public function toggleFavorite(): Response
    {
        if ($guard = $this->requireUser()) {
            return $guard;
        }

        $productId = (int) ($this->requestData()['product_id'] ?? 0);
        if ($productId <= 0) {
            return $this->json(['ok' => false, 'message' => 'Некоректний ID товару.'], 422);
        }

        $added = (new Favorite())->toggle(Auth::id(), $productId);

        return $this->json(['ok' => true, 'added' => $added]);
    }

    public function store(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        try {
            $data = $this->validatedPayload();
        } catch (\InvalidArgumentException|\RuntimeException $exception) {
            return $this->json(['ok' => false, 'message' => $exception->getMessage()], 422);
        }

        $id = (new Product())->create($data);

        return $this->json(['ok' => true, 'id' => $id], 201);
    }

    public function update(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $payload = $this->requestData();
        $id = (int) ($payload['id'] ?? 0);

        try {
            $data = $this->validatedPayload($payload);
        } catch (\InvalidArgumentException|\RuntimeException $exception) {
            return $this->json(['ok' => false, 'message' => $exception->getMessage()], 422);
        }

        (new Product())->update($id, $data);

        return $this->json(['ok' => true]);
    }

    public function destroy(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $id = (int) ($this->requestData()['id'] ?? 0);
        (new Product())->delete($id);

        return $this->json(['ok' => true]);
    }

    private function validatedPayload(?array $source = null): array
    {
        $source ??= $this->requestData();
        $name = trim((string) ($source['name'] ?? ''));
        $description = trim((string) ($source['description'] ?? ''));
        $price = (float) ($source['price'] ?? 0);
        $old_price = !empty($source['old_price']) ? (float) $source['old_price'] : null;
        $category = trim((string) ($source['category'] ?? '')) ?: 'Унісекс';
        $image_path = trim((string) ($source['image_path'] ?? ''));
        $uploadedImage = $this->uploadImageFile('image');

        if ($uploadedImage !== null) {
            $image_path = $uploadedImage;
        }

        if ($name === '' || $description === '' || $price <= 0 || $category === '') {
            throw new \InvalidArgumentException('Назва, опис, категорія і ціна більше 0 є обовʼязковими.');
        }

        return compact('name', 'description', 'price', 'old_price', 'category', 'image_path');
    }
}
