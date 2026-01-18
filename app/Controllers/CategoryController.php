<?php

namespace App\Controllers;

use App\Core\Controller;

class CategoryController extends Controller
{
    public function show($id)
    {
        $this->render('category.tpl', [
            'title' => "Страница категории #{$id}",
            'category_id' => $id,
            'category_name' => "Категория {$id}",
            'description' => "Это демонстрационная страница категории. Здесь будет список статей категории {$id}."
        ]);
    }
}
