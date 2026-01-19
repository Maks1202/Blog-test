<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ArticleModel;

class ArticleController extends Controller
{
    public function show($id)
    {
        $articleModel = new ArticleModel();
        
        // Получаем статью
        $article = $articleModel->getById($id);
        
        if (!$article) {
            http_response_code(404);
            $this->render('404.tpl', ['title' => 'Статья не найдена']);
            return;
        }

        // Увеличиваем счетчик просмотров
        $articleModel->incrementViews($id);

        // Получаем похожие статьи
        $similarArticles = [];
        if (!empty($article['categories_ids'])) {
            $similarArticles = $articleModel->getSimilarArticles($id, $article['categories_ids'], 3);
        }

        // Если похожих статей мало, добавляем случайные
        if (count($similarArticles) < 3) {
            $randomArticles = $articleModel->getRandom(3 - count($similarArticles));
            $similarArticles = array_merge($similarArticles, $randomArticles);
        }

        // Получаем информацию о категориях
        $categories = [];
        if (!empty($article['categories_names'])) {
            $categoryNames = explode(', ', $article['categories_names']);
            $categoryIds = explode(',', $article['categories_ids']);
            
            foreach ($categoryIds as $index => $categoryId) {
                $categories[] = [
                    'id' => $categoryId,
                    'name' => $categoryNames[$index] ?? 'Категория'
                ];
            }
        }

        // Получаем популярные статьи для сайдбара
        $popularArticles = $articleModel->getPopular(5);

        $this->render('main.tpl', [
            'title' => 'Blogy | Article: ' . $article['title'],
            'page' => 'article',
            'article' => $article,
            'similarArticles' => $similarArticles,
            'categories' => $categories,
            'popularArticles' => $popularArticles,
            'footer' => Array(
                'dateY' => date('Y')
            )
        ]);
    }
}
