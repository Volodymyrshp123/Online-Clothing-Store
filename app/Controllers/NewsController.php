<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\News;

final class NewsController extends Controller
{
    public function page(): Response
    {
        return $this->view('modules/news', [
            'title' => 'Акції та новини',
            'news' => (new News())->all(),
        ]);
    }

    public function index(): Response
    {
        $limit = (int) ($_GET['limit'] ?? 10);
        $offset = (int) ($_GET['offset'] ?? 0);
        $model = new News();

        return $this->json([
            'ok' => true,
            'items' => $model->all($limit, $offset),
            'total' => $model->count(),
            'limit' => $limit,
            'offset' => $offset,
        ]);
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

        $id = (new News())->create($data);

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

        (new News())->update($id, $data);

        return $this->json(['ok' => true]);
    }

    public function destroy(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $id = (int) ($this->requestData()['id'] ?? 0);
        (new News())->delete($id);

        return $this->json(['ok' => true]);
    }

    private function validatedPayload(?array $source = null): array
    {
        $source ??= $this->requestData();
        $title = trim((string) ($source['title'] ?? ''));
        $body = trim((string) ($source['body'] ?? ''));
        $image_path = trim((string) ($source['image_path'] ?? ''));
        $uploadedImage = $this->uploadImageFile('image');

        if ($uploadedImage !== null) {
            $image_path = $uploadedImage;
        }

        if ($title === '' || $body === '') {
            throw new \InvalidArgumentException('Заголовок і текст є обовʼязковими.');
        }

        return compact('title', 'body', 'image_path');
    }
}
