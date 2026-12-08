<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], int $status = 200): Response
    {
        return Response::view($view, $data, $status);
    }

    protected function json(array $payload, int $status = 200): Response
    {
        return Response::json($payload, $status);
    }

    protected function redirect(string $location): Response
    {
        return Response::redirect($location);
    }

    protected function requestData(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw ?: '{}', true);

            return is_array($decoded) ? $decoded : [];
        }

        return $_POST;
    }

    protected function uploadImageFile(string $field): ?string
    {
        $file = $_FILES[$field] ?? null;

        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Не вдалося завантажити файл.');
        }

        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            throw new \RuntimeException('Файл занадто великий (макс. 2МБ).');
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        $mime = mime_content_type($file['tmp_name']);

        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Підтримуються JPG, PNG, WEBP або GIF.');
        }

        $uploadDir = BASE_PATH . '/public/uploads';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $filename = uniqid($field . '_', true) . '.' . $allowed[$mime];
        $target = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            throw new \RuntimeException('Не вдалося зберегти файл.');
        }

        return '/uploads/' . $filename;
    }

    protected function requireAdmin(): ?Response
    {
        if (!Auth::isAdmin()) {
            return $this->json(['ok' => false, 'message' => 'Потрібні права адміністратора.'], 403);
        }

        return null;
    }

    protected function requireUser(): ?Response
    {
        if (!Auth::check()) {
            return $this->json(['ok' => false, 'message' => 'Потрібна авторизація.'], 401);
        }

        return null;
    }
}
