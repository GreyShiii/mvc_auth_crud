<?php
namespace App\Controllers;
use App\Models\Post;
use Core\Auth;

class PostController {
    private Post $post;

    public function __construct(Post $post) {
        $this->post = $post;
    }

    public function showCreate() {
        Auth::guest();
        $users = $this->post->getPosts();
        require __DIR__ . '../views/posts/index.php';
        exit();
    }

    public function showEdit() {
        Auth::guest();
        $id = $_GET['id'];
        $user = $this->post->getById($id);
        require __DIR__ . '../views/posts/edit.php';
        exit();
    }

    public function createPost(string $title, string $body) {
        $title = $_POST['title'];
        $body = $_POST['body'];

        $this->post->createPost($title, $body);
        header("Location: /OOP(PHP)/auth_posts/public/dashboard");
        exit();
    }

    public function editPost(string $title, string $body, int $id) {
        $title = $_POST['title'];
        $body = $_POST['body'];
        $id = $_GET['id'];

        $this->post->editPost($title, $body, $id);
        header("Location: /OOP(PHP)/auth_posts/public/dashboard");
        exit();
    }
}
?>