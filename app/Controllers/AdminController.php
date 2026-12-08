<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Models\User;
use Throwable;

final class AdminController extends Controller
{
    public function index(): Response
    {
        if (!Auth::isAdmin()) {
            return $this->redirect('/login');
        }

        $users = [];
        $dbError = null;

        try {
            $users = (new User())->all();
        } catch (Throwable $exception) {
            $dbError = 'Неможливо прочитати користувачів. Перевірте MySQL.';
        }

        return $this->view('admin/index', [
            'title' => 'Адмін-панель',
            'user' => Auth::user(),
            'users' => $users,
            'dbError' => $dbError,
        ]);
    }

    public function exitEditMode(): Response
    {
        return $this->redirect('/');
    }
}
