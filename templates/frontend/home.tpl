<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; line-height: 1.6; color: #333; max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: linear-gradient(135deg, #2c3e50, #4a6491); color: white; padding: 2rem; border-radius: 5px; margin-bottom: 2rem; }
        h1 { margin-bottom: 1rem; }
        .content { padding: 2rem; background: #f8f9fa; border-radius: 5px; margin-bottom: 2rem; }
        .menu { display: flex; gap: 1rem; margin-top: 2rem; }
        .menu a { background: #3498db; color: white; padding: 0.7rem 1.5rem; border-radius: 3px; text-decoration: none; }
        .menu a:hover { background: #2980b9; }
        .debug { background: #e8f4fc; padding: 1rem; border-radius: 5px; margin-top: 2rem; font-family: monospace; }
        .debug h3 { margin-bottom: 0.5rem; color: #2c3e50; }
    </style>
</head>
<body>
    <header>
        <h1>{$title}</h1>
        <p>Простой блог на чистом PHP с использованием Docker, MySQL и Smarty</p>
    </header>

    <div class="content">
        <h2>🎉 Поздравляем! Роутинг работает!</h2>
        <p>{$welcome}</p>
        <p>{$description}</p>
        
        <div class="menu">
            <a href="/">Главная</a>
            <a href="/category/1">Категория 1</a>
            <a href="/category/2">Категория 2</a>
            <a href="/article/1">Статья 1</a>
            <a href="/article/2">Статья 2</a>
            <a href="/not-found">Несуществующая страница (404)</a>
        </div>
    </div>
</body>
</html>
