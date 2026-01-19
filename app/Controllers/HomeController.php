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
        // Популярные статьи для сайдбара
        $popularArticles = $articleModel->getPopular(5);

        $this->render('main.tpl', [
            'title' => 'Blogy',
            'page' => 'home',
            'categories' => $categories,
            'popularArticles' => $popularArticles,
            'totalCategories' => count($categories),
            'footer' => Array(
                'dateY' => date('Y')
            )
        ]);
    }
}