<?php

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\ChatController;
use App\Controllers\GalleryController;
use App\Controllers\HomeController;
use App\Controllers\NewsController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/news', [NewsController::class, 'page']);
$router->get('/product', [ProductController::class, 'show']);
$router->get('/catalog', [ProductController::class, 'page']);
$router->get('/gallery', [GalleryController::class, 'page']);
$router->get('/orders', [OrderController::class, 'page']);
$router->get('/chat', [ChatController::class, 'page']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/profile', [AuthController::class, 'profile']);

$router->get('/admin', [AdminController::class, 'index']);
$router->get('/admin/exit', [AdminController::class, 'exitEditMode']);

$router->get('/api/news', [NewsController::class, 'index']);
$router->post('/api/news', [NewsController::class, 'store']);
$router->post('/api/news/update', [NewsController::class, 'update']);
$router->post('/api/news/delete', [NewsController::class, 'destroy']);

$router->get('/api/gallery', [GalleryController::class, 'index']);
$router->post('/api/gallery', [GalleryController::class, 'store']);
$router->post('/api/gallery/delete', [GalleryController::class, 'destroy']);

$router->get('/api/products', [ProductController::class, 'index']);
$router->post('/api/products/favorite', [ProductController::class, 'toggleFavorite']);
$router->post('/api/products', [ProductController::class, 'store']);
$router->post('/api/products/update', [ProductController::class, 'update']);
$router->post('/api/products/delete', [ProductController::class, 'destroy']);

$router->get('/api/orders', [OrderController::class, 'index']);
$router->post('/api/orders', [OrderController::class, 'store']);
$router->post('/api/orders/update', [OrderController::class, 'update']);
$router->post('/api/orders/delete', [OrderController::class, 'destroy']);

$router->get('/api/private-chat/users', [ChatController::class, 'users']);
$router->get('/api/private-chat', [ChatController::class, 'index']);
$router->post('/api/private-chat', [ChatController::class, 'store']);
$router->post('/api/private-chat/delete', [ChatController::class, 'destroy']);
