<?php /** @var array $post */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit Post</h2>
    <form action="/OOP(PHP)/auth_posts/public/edit" method="POST">
        <input type="hidden" name="id" value="<?= $post['id'] ?>">
        <input type="text" name="title" value="<?= $post['title'] ?>"><br>
        <input type="text" name="body" value="<?= $post['body'] ?>"><br>
        <button type="submit">Update post</button>
        <a href="/OOP(PHP)/auth_posts/public/dashboard">Cancel</a>
    </form>
</body>
</html>