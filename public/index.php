<?php
require_once '../app/config/Database.php';
require_once '../app/models/User.php';
require_once '../app/models/Post.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/PostController.php';
require_once '../core/Router.php';
require_once '../core/Auth.php';

use App\Config\Database;
use App\Models\User;
use App\Controllers\AuthController;
use App\Controllers\PostController;
use App\Models\Post;

$db = Database::connect();
$user = new User();
$post = new Post();
$authController = new AuthController($user);
$postController = new PostController($post);
$router = new Router('/OOP(PHP)/auth_posts/public');
require '../routes.php';

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

?>