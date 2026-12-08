<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\GalleryImage;

final class GalleryController extends Controller
{
    public function page(): Response
    {
        return $this->view('modules/gallery', [
            'title' => 'Про Wearly',
            'images' => (new GalleryImage())->all(),
        ]);
    }

    public function index(): Response
    {
        return $this->json(['ok' => true, 'items' => (new GalleryImage())->all()]);
    }

    public function store(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $title = trim($_POST['title'] ?? '');
        $file = $_FILES['image'] ?? null;

        if ($title === '' || $file === null || $file['error'] !== UPLOAD_ERR_OK) {
            return $this->json(['ok' => false, 'message' => 'Додайте назву та файл зображення.'], 422);
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $mime = mime_content_type($file['tmp_name']);

        if (!isset($allowed[$mime])) {
            return $this->json(['ok' => false, 'message' => 'Підтримуються JPG, PNG, WEBP або GIF.'], 422);
        }

        $uploadDir = BASE_PATH . '/public/uploads';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $filename = uniqid('gallery_', true) . '.' . $allowed[$mime];
        $target = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return $this->json(['ok' => false, 'message' => 'Не вдалося зберегти файл.'], 500);
        }

        $path = '/uploads/' . $filename;
        $id = (new GalleryImage())->create($title, $path);

        return $this->json(['ok' => true, 'id' => $id, 'path' => $path], 201);
    }

    public function destroy(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $id = (int) ($this->requestData()['id'] ?? 0);
        (new GalleryImage())->delete($id);

        return $this->json(['ok' => true]);
    }
}
