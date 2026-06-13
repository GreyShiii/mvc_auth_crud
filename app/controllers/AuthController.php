<?php
namespace App\Controllers;
use App\Models\User;
use Core\Auth;

class AuthController {
    private User $user;

    public function __construct(User $user) {
        $this->user = $user;
    }

    public function showRegister() {
        Auth::guest();
        require __DIR__ . "/../views/auth/register.php";
        exit();
    }

    public function showLogin() {
        Auth::guest();
        require __DIR__ . "/../views/auth/login.php";
        exit();
    }

    public function showDashboard() {
        $username = Auth::username();
        require __DIR__ . "/../views/posts/index.php";
        exit();
    }

    public function registerUser() {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $existingUsername = $this->user->findByUsername($username);
        $existingEmail = $this->user->findByEmail($email);
        
        if (empty($username) || empty($email) || empty($password)) {
            Auth::setFlash('error', 'Please fill all fields');
            header("Location: /OOP(PHP)/auth_posts/public/register");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Auth::setFlash('error', 'Invalid email format');
            header("Location: /OOP(PHP)/auth_posts/public/register");
            exit();
        }

        if ($existingEmail) {
            Auth::setFlash('error', 'Email already exist');
            header("Location: /OOP(PHP)/auth_posts/public/register");
            exit();
        }

        if ($existingUsername) {
            Auth::setFlash('error', 'Username already exist');
            header("Location: /OOP(PHP)/auth_posts/public/register");
            exit();
        }

        if (strlen($password) < 8) {
            Auth::setFlash('error', 'Password must be at least 8 characters');
            header("Location: /OOP(PHP)/auth_posts/public/register");
            exit();
        }

        $this->user->create($username, $email, $password);
        Auth::setFlash('success', 'Account created successfully');
        header("Location: /OOP(PHP)/auth_posts/public/login");
        exit();
    }

    public function loginUser() {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $user = $this->user->findByEmail($email);

        if (empty($email) || empty($password)) {
            Auth::setFlash('error', 'Please fill all fields');
            header("Location: /OOP(PHP)/auth_posts/public/login");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Auth::setFlash('error', 'Invalid email format');
            header("Location: /OOP(PHP)/auth_posts/public/login");
            exit();
        }

        if (!$user || !password_verify($password, $user['password'])) {
            Auth::setFlash('error', 'Invalid email or password');
            header("Location: /OOP(PHP)/auth_posts/public/login");
            exit();
        }


        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: /OOP(PHP)/auth_posts/public/dashboard");
        exit();
    }

    public function destroy() {
        Auth::destroy();
        header("Location: /OOP(PHP)/auth_posts/public/login");
        exit();
    }
}
?>