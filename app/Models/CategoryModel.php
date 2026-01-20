<?php

namespace App\Models;

use App\Core\Database;

class CategoryModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Получить все категории, в которых есть статьи
    public function getAllWithArticles()
    {
        $query = "SELECT DISTINCT c.* FROM categories c
                  INNER JOIN article_category ac ON c.id = ac.category_id
                  INNER JOIN articles a ON ac.article_id = a.id
                  ORDER BY c.name ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Получить категорию по ID
    public function getById($id)
    {
        $query = "SELECT * FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Получить статьи категории с пагинацией и сортировкой
    public function getCategoryArticles($categoryId, $orderBy = 'created_at', $orderDir = 'DESC', $page = 1, $perPage = 5)
    {
        $offset = ($page - 1) * $perPage;
        
        // Валидация параметров сортировки
        $allowedOrder = ['created_at', 'views', 'title'];
        $orderBy = in_array($orderBy, $allowedOrder) ? $orderBy : 'created_at';
        $orderDir = strtoupper($orderDir) === 'ASC' ? 'ASC' : 'DESC';

        $query = "SELECT a.* FROM articles a
                  INNER JOIN article_category ac ON a.id = ac.article_id
                  WHERE ac.category_id = :category_id
                  ORDER BY a.{$orderBy} {$orderDir}
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'category_id' => $categoryId,
            'limit' => $perPage,
            'offset' => $offset
        ]);
        return $stmt->fetchAll();
    }

    // Получить количество статей в категории
    public function getArticlesCount($categoryId)
    {
        $query = "SELECT COUNT(*) as count FROM article_category ac
                  INNER JOIN articles a ON ac.article_id = a.id
                  WHERE ac.category_id = :category_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute(['category_id' => $categoryId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    // Получить последние N статей категории
    public function getLatestArticles($categoryId, $limit = 3)
    {
        $query = "SELECT 
                a.*,
                CASE 
                    WHEN LENGTH(a.content) > 250 
                    THEN CONCAT(LEFT(a.content, 247), '...')
                    ELSE a.content
                END AS short_content
              FROM articles a
              INNER JOIN article_category ac ON a.id = ac.article_id
              WHERE ac.category_id = :category_id
              ORDER BY a.created_at DESC
              LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            'category_id' => $categoryId,
            'limit' => $limit
        ]);
        return $stmt->fetchAll();
    }
}
