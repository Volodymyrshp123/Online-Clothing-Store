<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\User;
use Throwable;

final class AuthController extends Controller
{
    public function showLogin(): Response
    {
        return $this->view('auth/login', ['title' => 'Вхід']);
    }

    public function login(): Response
    {
        $email = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return $this->view('auth/login', [
                'title' => 'Вхід',
                'error' => 'Неправильний логін або пароль.',
            ], 422);
        }

        Auth::login($user);

        return $this->redirect(Auth::isAdmin() ? '/admin' : '/profile');
    }

    public function showRegister(): Response
    {
        return $this->view('auth/register', ['title' => 'Реєстрація']);
    }

    public function register(): Response
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return $this->view('auth/register', [
                'title' => 'Реєстрація',
                'error' => 'Заповніть імʼя, коректний email і пароль від 6 символів.',
            ], 422);
        }

        try {
            $userModel = new User();
            $userModel->create($name, $email, $password);
            $user = $userModel->findByEmail($email);
            Auth::login($user);
        } catch (Throwable $exception) {
            return $this->view('auth/register', [
                'title' => 'Реєстрація',
                'error' => 'Користувач із таким email вже існує або база даних недоступна.',
            ], 422);
        }

        return $this->redirect('/profile');
    }

    public function logout(): Response
    {
        Auth::logout();

        return $this->redirect('/');
    }

    public function profile(): Response
    {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        $user = Auth::user();
        $orders = [];
        $favorites = [];

        if (($user['role'] ?? '') !== 'admin') {
            $orders = (new Order())->findByEmail((string) ($user['email'] ?? ''));
            $favorites = (new Favorite())->getUserFavorites(Auth::id());
        }

        return $this->view('auth/profile', [
            'title' => 'Профіль',
            'user' => $user,
            'orders' => $orders,
            'favorites' => $favorites,
        ]);
    }
}
