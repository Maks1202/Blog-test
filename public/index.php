<?php
// Включаем вывод ошибок для отладки
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

// Создаем роутер и настраиваем маршруты
$router = new Router();

// Главная страница
$router->add('/', 'HomeController@index');

// Страница категории
$router->add('/category/{id}', 'CategoryController@show');

// Страница статьи
$router->add('/article/{id}', 'ArticleController@show');

// Обработка текущего запроса
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$router->dispatch($uri);