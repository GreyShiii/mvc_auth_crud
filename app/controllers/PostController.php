<?php
namespace App\Controllers;
use App\Models\Post;
use Core\Auth;

class PostController {
    private Post $post;

    public function __construct(Post $post) {
        $this->post = $post;
    }

    public function index() {
        Auth::check();
        $userId = Auth::id();
        $username = Auth::username();
        $posts = $this->post->getPosts($userId);
        require __DIR__ . "/../views/posts/index.php";
        exit();
    }

    public function showCreate() {
        Auth::check();
        require __DIR__ . '/../views/posts/create.php';
        exit();
    }

    public function createPost() {
        $title = $_POST['title'];
        $body = $_POST['body'];
        $userId = Auth::id();

        $this->post->createPost($userId ,$title, $body);
        header("Location: /OOP(PHP)/auth_posts/public/dashboard");
        exit();
    }

    public function showEdit() {
        Auth::check();
        $id = $_GET['id'];
        $post = $this->post->getById($id);
        require __DIR__ . '/../views/posts/edit.php';
        exit();
    }

    public function showPost() {
        $username = Auth::username();
        require __DIR__ . "/../views/posts/index.php";
        exit();
    }


    public function editPost() {
        $title = $_POST['title'];
        $body = $_POST['body'];
        $id = (int)$_POST['id'];

        $this->post->editPost($title, $body, $id);
        header("Location: /OOP(PHP)/auth_posts/public/dashboard");
        exit();
    }

    public function deletePost() {
        $id = $_GET['id'];
        $this->post->deletePost($id);
        header("Location: /OOP(PHP)/auth_posts/public/dashboard");
        exit();
    }
}
?>