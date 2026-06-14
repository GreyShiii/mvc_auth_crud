<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Create Post</h2>
    <form action="/OOP(PHP)/auth_posts/public/create" method="POST">
        <input type="text" name="title" placeholder="Title"><br>
        <input type="text" name="body" placeholder="Body"><br>
        <button type="submit">Create post</button>
        <a href="/OOP(PHP)/auth_posts/public/dashboard">Cancel</a>
    </form>
</body>
</html>