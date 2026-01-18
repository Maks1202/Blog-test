<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $this->render('home.tpl', [
            'title' => 'Главная страница блога',
            'welcome' => 'Добро пожаловать в наш блог!',
            'description' => 'Это демонстрационная главная страница. Здесь будут отображаться категории и последние статьи.'
        ]);
    }
}
