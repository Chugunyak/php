<?php
require_once 'functions.php';
$posts = get_all_posts();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой учебный блог</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Мой блог</h1>
        <p><a href="add.php">➕ Написать новый пост</a></p>

        <?php if (empty($posts)): ?>
            <p>Пока нет ни одного поста.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <article class="post-preview">
                    <h2><a href="post.php?slug=<?= urlencode($post['slug']) ?>"><?= htmlspecialchars($post['title']) ?></a></h2>
                    <small><?= htmlspecialchars($post['date']) ?></small>
                    <p><?= substr(strip_tags($post['body']), 0, 200) ?>...</p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>