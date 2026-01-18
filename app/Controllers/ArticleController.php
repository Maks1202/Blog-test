<?php

namespace App\Controllers;

use App\Core\Controller;

class ArticleController extends Controller
{
    public function show($id)
    {
        $this->render('article.tpl', [
            'title' => "Статья #{$id}",
            'article_id' => $id,
            'article_title' => "Демонстрационная статья {$id}",
            'description' => "Это демонстрационная страница статьи. Здесь будет полный текст статьи {$id}."
        ]);
    }
}
