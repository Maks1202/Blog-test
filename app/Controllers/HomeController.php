<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryModel;
use App\Models\ArticleModel;

class HomeController extends Controller
{
    public function index()
    {
        $categoryModel = new CategoryModel();

        // Получаем категории с статьями
        $categories = $categoryModel->getAllWithArticles();

        $articleModel = new ArticleModel();

        // Для каждой категории получаем статьи
        $categoriesWithArticles = [];
        foreach ($categories as $category) {
            $categoriesWithArticles[] = [
                'category' => $category,
                'articles' => $categoryModel->getLatestArticles($category['id'], 3) // 3 статьи на категорию
            ];
        }

        $this->render('main.tpl', [
            'title' => 'Blogy',
            'page' => 'home',
            'categoriesWithArticles' => $categoriesWithArticles,
            'footer' => array(
                'dateY' => date('Y')
            )
        ]);
    }
}