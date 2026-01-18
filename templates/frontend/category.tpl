<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .breadcrumb { margin-bottom: 1rem; }
        .breadcrumb a { color: #3498db; text-decoration: none; }
        header { background: #f8f9fa; padding: 2rem; border-radius: 5px; margin-bottom: 2rem; border-left: 5px solid #3498db; }
        h1 { margin-bottom: 1rem; color: #2c3e50; }
        .content { padding: 2rem; background: white; border-radius: 5px; margin-bottom: 2rem; border: 1px solid #ddd; }
        .menu { display: flex; gap: 1rem; margin-top: 2rem; }
        .menu a { background: #3498db; color: white; padding: 0.7rem 1.5rem; border-radius: 3px; text-decoration: none; }
        .menu a:hover { background: #2980b9; }
        .debug { background: #e8f4fc; padding: 1rem; border-radius: 5px; margin-top: 2rem; font-family: monospace; }
        .debug h3 { margin-bottom: 0.5rem; color: #2c3e50; }
    </style>
</head>
<body>
    <div class="breadcrumb">
        <a href="/">Главная</a> → <strong>Категория {$category_id}</strong>
    </div>

    <header>
        <h1>{$category_name}</h1>
        <p>Страница категории блога</p>
    </header>

    <div class="content">
        <h2>📂 Категория #{$category_id}</h2>
        <p>{$description}</p>
        <p>Здесь будет:</p>
        <ul>
            <li>Список статей категории</li>
            <li>Сортировка статей (по дате, просмотрам)</li>
            <li>Пагинация (разбивка на страницы)</li>
        </ul>
        
        <div class="menu">
            <a href="/">На главную</a>
            <a href="/category/1">Категория 1</a>
            <a href="/category/2">Категория 2</a>
            <a href="/article/1">Статья 1</a>
        </div>
    </div>

    <div class="debug">
        <h3>🔧 Техническая информация:</h3>
        <p><strong>Текущий шаблон:</strong> category.tpl</p>
        <p><strong>Контроллер:</strong> CategoryController::show({$category_id})</p>
        <p><strong>Маршрут:</strong> /category/{$category_id}</p>
        <p><strong>Smarty переменные:</strong> title="{$title}", category_id="{$category_id}"</p>
    </div>
</body>
</html>
