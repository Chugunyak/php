<?php
require_once 'functions.php';
$error = '';
$success = false;

if ($_POST) {
    $title = sanitize_input($_POST['title'] ?? '');
    $body = sanitize_input($_POST['body'] ?? '');

    if (!$title || !$body) {
        $error = 'Заголовок и текст не могут быть пустыми.';
    } else {
        $slug = date('Y-m-d-H-i-s');
        $file = __DIR__ . '/posts/' . $slug . '.txt';
        $date = date('d.m.Y H:i');
        file_put_contents($file, "$title\n$date\n$body");
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новый пост</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Написать пост</h1>

        <?php if ($success): ?>
            <p style="color: green;">Пост успешно добавлен! <a href="index.php">Перейти к блогу</a></p>
        <?php else: ?>
            <?php if ($error): ?>
                <p style="color: red;"><?= $error ?></p>
            <?php endif; ?>
            <form method="POST">
                <p>
                    <label>Заголовок:<br>
                    <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" size="60" required>
                    </label>
                </p>
                <p>
                    <label>Текст поста:<br>
                    <textarea name="body" rows="10" cols="60" required><?= htmlspecialchars($_POST['body'] ?? '') ?></textarea>
                    </label>
                </p>
                <p>
                    <button type="submit">Опубликовать</button>
                    <a href="index.php">Отмена</a>
                </p>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>