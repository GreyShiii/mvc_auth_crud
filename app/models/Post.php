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

    public function getPosts() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createPost(string $title, string $body) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (title, body) VALUES (:title, :body)");
        return $stmt->execute([
            ':title' => $title,
            ':body' => $body
        ]);
    }

    public function editPost(string $title, string $body, int $id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET title = :title, body = :body WHERE id = :id");
        return $stmt->execute([
            ':title' => $title,
            ':body' => $body
        ]);
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>