<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CategoryModel;

class CategoryController extends Controller
{
    public function show($id)
    {
        $categoryModel = new CategoryModel();
        
        // Получаем категорию
        $category = $categoryModel->getById($id);
        
        if (!$category) {
            http_response_code(404);
            $this->render('404.tpl', ['title' => 'Категория не найдена']);
            return;
        }

        // Параметры пагинации
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 5;
        
        // Параметры сортировки (исправляем published_at на created_at)
        $orderBy = $_GET['order_by'] ?? 'created_at';
        $orderDir = $_GET['order_dir'] ?? 'DESC';

        // Получаем статьи категории
        $articles = $categoryModel->getCategoryArticles($id, $orderBy, $orderDir, $page, $perPage);
        $totalArticles = $categoryModel->getArticlesCount($id);
        $totalPages = ceil($totalArticles / $perPage);

        // Доступные варианты сортировки (исправляем published_at на created_at)
        $sortingOptions = [
            'created_at' => ['DESC' => 'Сначала новые', 'ASC' => 'Сначала старые'],
            'views' => ['DESC' => 'По популярности', 'ASC' => 'По просмотрам (возр.)'],
            'title' => ['ASC' => 'По названию (А-Я)', 'DESC' => 'По названию (Я-А)']
        ];

        $this->render('main.tpl', [
            'title' => 'Blogy | Categories', // исправляем на массив
            'page' => 'category',
            'category' => $category,
            'articles' => $articles,
            'pagination' => [
                'current' => $page,
                'total' => $totalPages,
                'url' => "/category/{$id}?" . http_build_query([
                    'order_by' => $orderBy,
                    'order_dir' => $orderDir
                ]) . "&page="
            ],
            'sorting' => [
                'order_by' => $orderBy,
                'order_dir' => $orderDir
            ],
            'sortingOptions' => $sortingOptions,
            'totalArticles' => $totalArticles,
            'footer' => Array(
                'dateY' => date('Y')
            )
        ]);
    }
}
