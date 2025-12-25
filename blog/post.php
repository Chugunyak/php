<?php
require_once 'functions.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    die('Пост не указан.');
}

$post = get_post_by_slug($slug);
if (!$post) {
    die('Пост не найден.');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <small><?= htmlspecialchars($post['date']) ?></small>
        <div class="post-body">
            <?= nl2br(htmlspecialchars($post['body'])) ?>
        </div>
        <p><a href="index.php">← Назад к списку</a></p>
    </div>
</body>
</html>