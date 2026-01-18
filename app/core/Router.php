<?php

namespace App\Core;

class Router
{
    private $routes = [];
    
    // Добавление маршрута
    public function add($pattern, $controllerAction)
    {
        $this->routes[$pattern] = $controllerAction;
    }
    
    // Обработка текущего запроса
    public function dispatch($uri)
    {
        
        $uri = $this->removeQueryString($uri);
        
        // Если URI пустой, делаем его главной страницей
        if ($uri === '') {
            $uri = '/';
        }
        
        foreach ($this->routes as $pattern => $controllerAction) {
        }
        
        foreach ($this->routes as $pattern => $controllerAction) {
            
            // Заменяем {id} на регулярное выражение
            $regexPattern = preg_replace('/\{(\w+)\}/', '(\d+)', $pattern);
            $regexPattern = str_replace('/', '\/', $regexPattern);
            
            
            if (preg_match("#^$regexPattern$#", $uri, $matches)) {
                
                array_shift($matches); // Убираем полное совпадение
                
                return $this->callController($controllerAction, $matches);
            } else {
            }
        }
        
        // Если маршрут не найден
        $this->show404();
    }
    
    // Вызов контроллера
    private function callController($controllerAction, $params)
    {
        
        list($controllerName, $method) = explode('@', $controllerAction);
        $controllerClass = "App\\Controllers\\" . $controllerName;
        
        
        if (class_exists($controllerClass)) {
            $controller = new $controllerClass();
            
            if (method_exists($controller, $method)) {
                return call_user_func_array([$controller, $method], $params);
            } else {
                throw new \Exception("Метод $method не найден в контроллере $controllerClass");
            }
        }
        
        throw new \Exception("Контроллер $controllerClass не найден");
    }
    
    // Убираем GET-параметры из URL
    private function removeQueryString($uri)
    {
        if ($uri != '') {
            $parts = explode('?', $uri, 2);
            if (strpos($parts[0], '=') === false) {
                $result = rtrim($parts[0], '/');
                // Если после rtrim получилась пустая строка, вернем '/'
                if ($result === '') {
                    return '/';
                }
                return $result;
            }
        }
        return $uri;
    }
    
    // Страница 404
    private function show404()
    {
        http_response_code(404);
        exit;
    }
}