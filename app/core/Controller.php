<?php

namespace App\Core;

class Controller
{
    protected $smarty;
    
    public function __construct()
    {
        // Инициализируем Smarty - используем правильное пространство имен для Smarty 5
        $this->smarty = new \Smarty\Smarty();
        
        // Настраиваем пути
        $this->smarty->setTemplateDir(__DIR__ . '/../../templates/frontend/');
        $this->smarty->setCompileDir(__DIR__ . '/../../templates/compile/');
        $this->smarty->setCacheDir(__DIR__ . '/../../templates/cache/');
        $this->smarty->caching = false; // Отключаем кэш при разработке
        
        // Базовые настройки
        $this->smarty->assign('base_url', '');
    }
    
    // Рендеринг шаблона
    protected function render($template, $data = [])
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }
    
    // Редирект
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
    
    // JSON ответ
    protected function json($data)
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}