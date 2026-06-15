<?php
namespace App\Models;
use App\Config\Database;
use PDO;

class Post {
    private PDO $db;
    private $table = "posts";

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getPosts($userId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createPost(int $userId, string $title, string $body) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (user_id, title, body) VALUES (:user_id, :title, :body)");
        return $stmt->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':body' => $body
        ]);
    }

    public function editPost(string $title, string $body, int $id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET title = :title, body = :body WHERE id = :id");
        return $stmt->execute([
            ':title' => $title,
            ':body' => $body,
            ':id' => $id
        ]);
    }

    public function deletePost(int $id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>