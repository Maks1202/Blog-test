<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .error-container { text-align: center; padding: 3rem; background: white; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 500px; }
        .error-code { font-size: 6rem; color: #e74c3c; margin-bottom: 1rem; line-height: 1; }
        .error-message { font-size: 1.8rem; margin-bottom: 1rem; color: #2c3e50; }
        .error-description { color: #7f8c8d; margin-bottom: 2rem; line-height: 1.6; }
        .btn { display: inline-block; background: #3498db; color: white; padding: 0.8rem 1.8rem; border-radius: 5px; text-decoration: none; margin: 0 0.5rem; transition: background 0.3s; }
        .btn:hover { background: #2980b9; }
        .btn-secondary { background: #95a5a6; }
        .btn-secondary:hover { background: #7f8c8d; }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <div class="error-message">Страница не найдена</div>
        <p class="error-description">Запрашиваемая страница не существует или была перемещена. Проверьте правильность URL или вернитесь на главную.</p>
        <div>
            <a href="/" class="btn">На главную</a>
            <a href="javascript:history.back()" class="btn btn-secondary">Назад</a>
        </div>
    </div>
</body>
</html>
