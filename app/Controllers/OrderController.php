<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Models\Order;
use App\Models\Product;

final class OrderController extends Controller
{
    private const STATUSES = ['new', 'processing', 'shipped', 'completed', 'cancelled'];

    public function page(): Response
    {
        return $this->view('modules/orders', [
            'title' => 'Оформлення замовлення',
            'user' => Auth::user(),
        ]);
    }

    public function index(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $orders = (new Order())->all();
        
        // Enhance with full details for admin
        $model = new Order();
        foreach ($orders as &$order) {
            $details = $model->find((int)$order['id']);
            $order['items'] = $details['items'];
        }

        return $this->json(['ok' => true, 'items' => $orders]);
    }

    public function store(): Response
    {
        $payload = $this->requestData();
        $items = $payload['items'] ?? [];

        if (empty($items)) {
            return $this->json(['ok' => false, 'message' => 'Кошик порожній.'], 422);
        }

        try {
            $data = $this->validatedPayload($payload);
            $totalPrice = 0;
            foreach ($items as $item) {
                $totalPrice += (float)$item['price'] * (int)$item['quantity'];
            }
            $data['total_price'] = $totalPrice;

            $id = (new Order())->create($data, $items);
        } catch (\InvalidArgumentException $exception) {
            return $this->json(['ok' => false, 'message' => $exception->getMessage()], 422);
        } catch (\Exception $exception) {
            return $this->json(['ok' => false, 'message' => 'Помилка при збереженні замовлення.'], 500);
        }

        return $this->json(['ok' => true, 'id' => $id, 'message' => 'Замовлення прийнято.'], 201);
    }

    private function validatedPayload(array $source): array
    {
        $data = [
            'customer_name' => trim((string) ($source['customer_name'] ?? '')),
            'phone' => trim((string) ($source['phone'] ?? '')),
            'email' => trim((string) ($source['email'] ?? '')),
            'address' => trim((string) ($source['address'] ?? '')),
            'comment' => trim((string) ($source['comment'] ?? '')),
        ];

        if ($data['customer_name'] === '' || $data['phone'] === '' || $data['address'] === '') {
            throw new \InvalidArgumentException('Заповніть імʼя, телефон та адресу доставки.');
        }

        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Вкажіть коректний email або залиште поле порожнім.');
        }

        return $data;
    }
}
