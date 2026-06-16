<!-- ehe -->
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: /OOP(PHP)/auth_posts/public/dashboard");
    exit();
} else {
    header("Location: /OOP(PHP)/auth_posts/public/login");
}
?>