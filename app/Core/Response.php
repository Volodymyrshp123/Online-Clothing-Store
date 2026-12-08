<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

final class Response
{
    private int $status = 200;
    private array $headers = [];
    private string $body = '';
    private array $statusBuffers = [];

    public static function view(string $view, array $data = [], int $status = 200): self
    {
        $response = new self();
        return $response->render($view, $data, $status);
    }

    public static function json(array $payload, int $status = 200): self
    {
        $response = new self();
        $response->status = $status;
        $response->headers['Content-Type'] = 'application/json; charset=utf-8';
        $response->body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        return $response;
    }

    public static function redirect(string $location): self
    {
        $response = new self();
        $response->status = 302;
        if (str_starts_with($location, '/') && !str_starts_with($location, '//')) {
            $location = \url($location);
        }
        $response->headers['Location'] = $location;

        return $response;
    }

    public static function notFound(): self
    {
        return self::view('errors/404', ['title' => 'Сторінку не знайдено'], 404);
    }

    public static function serverError(Throwable $exception): self
    {
        error_log($exception->getMessage());

        return self::view('errors/500', ['title' => 'Помилка сервера'], 500);
    }

    public function render(string $view, array $data = [], int $status = 200): self
    {
        $this->status = $status;
        $content = $this->bufferView($view, $data);

        $layoutData = array_merge($data, [
            'content' => $content,
            'statusCode' => $status,
            'appName' => config('app.name', 'Wearly'),
        ]);

        $this->statusBuffers[$status] = $this->bufferView('layouts/main', $layoutData);
        $this->body = $this->statusBuffers[$status];

        return $this;
    }

    public function send(): void
    {
        http_response_code($this->status);

        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }

        echo $this->body;
    }

    private function bufferView(string $view, array $data): string
    {
        $file = VIEW_PATH . '/' . $view . '.php';

        if (!is_file($file)) {
            throw new \RuntimeException("View {$view} not found.");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;

        return (string) ob_get_clean();
    }
}
