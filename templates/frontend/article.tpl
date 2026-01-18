<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .breadcrumb { margin-bottom: 1rem; }
        .breadcrumb a { color: #3498db; text-decoration: none; }
        header { margin-bottom: 2rem; }
        h1 { margin-bottom: 1rem; color: #2c3e50; }
        .article-meta { color: #666; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #eee; }
        .article-meta span { margin-right: 1.5rem; }
        .content { padding: 2rem; background: white; border-radius: 5px; margin-bottom: 2rem; border: 1px solid #ddd; }
        .menu { display: flex; gap: 1rem; margin-top: 2rem; }
        .menu a { background: #3498db; color: white; padding: 0.7rem 1.5rem; border-radius: 3px; text-decoration: none; }
        .menu a:hover { background: #2980b9; }
        .debug { background: #e8f4fc; padding: 1rem; border-radius: 5px; margin-top: 2rem; font-family: monospace; }
        .debug h3 { margin-bottom: 0.5rem; color: #2c3e50; }
        .similar { background: #f8f9fa; padding: 2rem; border-radius: 5px; margin-top: 3rem; }
    </style>
</head>
<body>
    <div class="breadcrumb">
        <a href="/">Главная</a> → <a href="/category/1">Категория 1</a> → <strong>Статья {$article_id}</strong>
    </div>

    <header>
        <h1>{$article_title}</h1>
        <div class="article-meta">
            <span>👁 0 просмотров</span>
            <span>📅 01.01.2024</span>
            <span>⏱ 5 мин чтения</span>
        </div>
    </header>

    <div class="content">
        <h2>📝 Статья #{$article_id}</h2>
        <p>{$description}</p>
        <p>Здесь будет:</p>
        <ul>
            <li>Полный текст статьи</li>
            <li>Счетчик просмотров</li>
            <li>Похожие статьи</li>
            <li>Категории статьи</li>
        </ul>
        
        <div class="menu">
            <a href="/">На главную</a>
            <a href="/category/1">Вернуться в категорию</a>
            <a href="/article/2">Следующая статья</a>
        </div>
    </div>

    <div class="similar">
        <h2>📚 Похожие статьи (заглушка)</h2>
        <p>Здесь будут отображаться 3 похожие статьи из той же категории.</p>
    </div>

    <div class="debug">
        <h3>🔧 Техническая информация:</h3>
        <p><strong>Текущий шаблон:</strong> article.tpl</p>
        <p><strong>Контроллер:</strong> ArticleController::show({$article_id})</p>
        <p><strong>Маршрут:</strong> /article/{$article_id}</p>
        <p><strong>Smarty переменные:</strong> title="{$title}", article_id="{$article_id}"</p>
    </div>
</body>
</html>
