<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

try {
    $pdo = Database::getConnection();
    echo "Запуск сидинга базы данных...\n\n";
    
    // Очистка таблиц
    echo "Очистка таблиц...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE article_category");
    $pdo->exec("TRUNCATE TABLE articles");
    $pdo->exec("TRUNCATE TABLE categories");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    // Загрузка категорий из JSON
    echo "Загрузка категорий...\n";
    $categoriesJson = file_get_contents(__DIR__ . '/data/categories.json');
    $categories = json_decode($categoriesJson, true);
    
    $categoryIdMap = []; // Сопоставление: JSON id -> реальный id в БД
    foreach ($categories as $cat) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$cat['name'], $cat['description']]);
        $realId = $pdo->lastInsertId();
        $categoryIdMap[$cat['id']] = $realId; // Сохраняем соответствие
        echo "  ✓ {$cat['name']} (JSON id: {$cat['id']} → DB id: $realId)\n";
    }
    
    // Загрузка статей из JSON
    echo "\nЗагрузка статей...\n";
    $articlesJson = file_get_contents(__DIR__ . '/data/articles.json');
    $articles = json_decode($articlesJson, true);
    
    foreach ($articles as $article) {
        // Добавляем created_at в запрос
        $stmt = $pdo->prepare("INSERT INTO articles (title, description, content, image_path, created_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $article['title'],
            $article['description'],
            $article['content'],
            $article['image_path'],
            $article['created_at']
        ]);
        $articleId = $pdo->lastInsertId();
        
        // Связываем статьи с категориями
        foreach ($article['categories'] as $jsonCategoryId) {
            $realCategoryId = $categoryIdMap[$jsonCategoryId];
            $stmt = $pdo->prepare("INSERT INTO article_category (article_id, category_id) VALUES (?, ?)");
            $stmt->execute([$articleId, $realCategoryId]);
        }
        
        echo "  ✓ {$article['title']} (дата: {$article['created_at']})\n";
    }
    
    // Статистика
    echo "\n✅ Сидинг завершен успешно!\n";
    echo "────────────────────────────────\n";
    echo "Категорий: " . count($categories) . "\n";
    echo "Статей: " . count($articles) . "\n";
    
} catch (Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
    exit(1);
}