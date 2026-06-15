<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Login</h2>
    <?php $errors =  \Core\Auth::getFlash('error') ?>
    <?php if ($errors): ?>
        <p style="color:red;"><?= $errors ?></p>
    <?php endif; ?>

    <?php $success = \Core\Auth::getFlash('success') ?>
    <?php if($success): ?>
        <p style="color:green;"><?= $success ?></p>
    <?php endif; ?>
    <form action="/OOP(PHP)/auth_posts/public/login" method="POST">
        <input type="text" name="email" placeholder="Email"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
        <p>No account? <a href="/OOP(PHP)/auth_posts/public/register">register</a> here</p>
    </form>
</body>
</html>