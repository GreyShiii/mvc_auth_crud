<?php
$router->get('/register', function() use ($authController) {
    $authController->showRegister();
})

->get('/login', function() use ($authController) {
    $authController->showLogin();
})

->get('/dashboard', function() use ($authController) {
    $authController->showDashboard();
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

->get('/create', function() use ($postController) {
    $postController->showCreate();
})

->get('/edit', function() use ($postController) {
    $postController->showEdit();
})

->post('/create', function() use ($postController) {
    $postController->createPost();
})

->post('/create', function() use ($postController) {
    $postController->editPost();
});
?>