<?php
// AUTH
$router->get('/register', function() use ($authController) {
    $authController->showRegister();
})

->get('/login', function() use ($authController) {
    $authController->showLogin();
})

->post('/register', function() use ($authController) {
    $authController->registerUser();
})

->post('/login', function() use ($authController) {
    $authController->loginUser();
})

->get('/logout', function() use ($authController) {
    $authController->destroy();
})

// POSTS
->get('/dashboard', function() use ($postController) {
    $postController->index();
})

->get('/create', function() use ($postController) {
    $postController->showCreate();
})

->post('/create', function() use ($postController) {
    $postController->createPost();
})

->get('/edit', function() use ($postController) {
    $postController->showEdit();
})

->post('/create', function() use ($postController) {
    $postController->editPost();
})

->get('/destroy', function() use ($postController) {
    $postController->deletePost();
});
?>