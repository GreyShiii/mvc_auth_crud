<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Register</h2>
    <?php $errors = \Core\Auth::getFlash('error'); ?>
    <?php if ($errors): ?>
        <p style="color:red;"><?= $errors ?></p>
    <?php endif; ?>
    <form action="/OOP(PHP)/auth_posts/public/register" method="POST">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="text" name="email" placeholder="Email"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Register</button>
        <p>Already have an account? <a href="/OOP(PHP)/auth_posts/public/login">login</a> here</p>
    </form>
</body>
</html>