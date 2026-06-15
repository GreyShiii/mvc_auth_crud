<?php

/** @var string $username */
/** @var array $posts */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Welcome, <?= $username ?></h1>
    <a href="/OOP(PHP)/auth_posts/public/logout">Logout</a>

    <h3>My Posts</h3>
    <a href="/OOP(PHP)/auth_posts/public/create">Add new Post</a>
    
    

    <table>
        <tr>
            <th>Title</th>
            <th>Body</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= $post['title'] ?></td>
                <td><?= $post['body'] ?></td>
                <td>
                    <a href="/OOP(PHP)/auth_posts/public/edit?id=<?= $post['id'] ?>">Edit</a>
                    <a href="/OOP(PHP)/auth_posts/public/destroy?id=<?= $post['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>