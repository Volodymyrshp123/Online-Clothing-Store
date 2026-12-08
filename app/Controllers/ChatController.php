<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Models\PrivateChat;

final class ChatController extends Controller
{
    public function page(): Response
    {
        return $this->view('modules/chat', [
            'title' => 'Чат',
            'user' => Auth::user(),
        ]);
    }

    public function users(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        return $this->json(['ok' => true, 'items' => (new PrivateChat())->users()]);
    }

    public function index(): Response
    {
        if ($guard = $this->requireUser()) {
            return $guard;
        }

        $userId = Auth::isAdmin()
            ? (int) ($_GET['user_id'] ?? 0)
            : (int) Auth::id();

        if ($userId <= 0) {
            return $this->json(['ok' => false, 'message' => 'Оберіть користувача.'], 422);
        }

        return $this->json([
            'ok' => true,
            'items' => (new PrivateChat())->messagesForUser($userId),
            'current_user_id' => Auth::id(),
        ]);
    }

    public function store(): Response
    {
        if ($guard = $this->requireUser()) {
            return $guard;
        }

        $data = $this->requestData();
        $message = trim((string) ($data['message'] ?? ''));
        $userId = Auth::isAdmin() ? (int) ($data['user_id'] ?? 0) : (int) Auth::id();

        if ($userId <= 0) {
            return $this->json(['ok' => false, 'message' => 'Оберіть користувача.'], 422);
        }

        if ($message === '') {
            return $this->json(['ok' => false, 'message' => 'Повідомлення не може бути порожнім.'], 422);
        }

        $id = (new PrivateChat())->send($userId, (int) Auth::id(), $message);

        return $this->json(['ok' => true, 'id' => $id], 201);
    }

    public function destroy(): Response
    {
        if ($guard = $this->requireAdmin()) {
            return $guard;
        }

        $id = (int) ($this->requestData()['id'] ?? 0);
        (new PrivateChat())->deleteMessage($id);

        return $this->json(['ok' => true]);
    }
}
