<?php

namespace App\Models;

use App\Core\Database;

class ArticleModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Получить статью по ID
    public function getById($id)
    {
        $query = "SELECT a.*, 
                         GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') as categories_names,
                         GROUP_CONCAT(DISTINCT c.id) as categories_ids
                  FROM articles a
                  LEFT JOIN article_category ac ON a.id = ac.article_id
                  LEFT JOIN categories c ON ac.category_id = c.id
                  WHERE a.id = :id
                  GROUP BY a.id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Получить все статьи по ID категории
    public function getByCategoryId($categoryId, $limit = null, $offset = 0)
    {
        $query = "SELECT a.* FROM articles a
              INNER JOIN article_category ac ON a.id = ac.article_id
              WHERE ac.category_id = :category_id
              ORDER BY a.created_at DESC";

        if ($limit !== null) {
            $query .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->db->prepare($query);

        $params = ['category_id' => $categoryId];
        if ($limit !== null) {
            $params['limit'] = $limit;
            $params['offset'] = $offset;
        }

        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Увеличить счетчик просмотров
    public function incrementViews($id)
    {
        $query = "UPDATE articles SET views = views + 1 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    // Получить похожие статьи (из тех же категорий)
    public function getSimilarArticles($articleId, $categoriesIds, $limit = 3)
    {
        if (empty($categoriesIds)) {
            return [];
        }

        $categoriesArray = explode(',', $categoriesIds);
        $placeholders = implode(',', array_fill(0, count($categoriesArray), '?'));

        $query = "SELECT DISTINCT a.* FROM articles a
                  INNER JOIN article_category ac ON a.id = ac.article_id
                  WHERE ac.category_id IN ($placeholders) 
                    AND a.id != ?
                  ORDER BY a.created_at DESC
                  LIMIT ?";

        $params = array_merge($categoriesArray, [$articleId, $limit]);
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Получить случайные статьи
    public function getRandom($limit = 3)
    {
        $query = "SELECT a.* FROM articles a
                  ORDER BY RAND()
                  LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['limit' => $limit]);
        return $stmt->fetchAll();
    }

    // Получить популярные статьи (по просмотрам)
    public function getPopular($limit = 5)
    {
        $query = "SELECT a.* FROM articles a
                  ORDER BY a.views DESC, a.created_at DESC
                  LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['limit' => $limit]);
        return $stmt->fetchAll();
    }
}
