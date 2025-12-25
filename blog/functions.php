<?php
// functions.php

function sanitize_input($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function get_all_posts() {
    $posts_dir = __DIR__ . '/posts/';
    $files = glob($posts_dir . '*.txt');
    $posts = [];

    usort($files, function($a, $b) {
        return filemtime($b) - filemtime($a); // сортировка по дате (новые первыми)
    });

    foreach ($files as $file) {
        $content = file_get_contents($file);
        $lines = explode("\n", $content, 3);
        $title = isset($lines[0]) ? trim($lines[0]) : 'Без заголовка';
        $date = isset($lines[1]) ? trim($lines[1]) : date('d.m.Y H:i', filemtime($file));
        $body = isset($lines[2]) ? trim($lines[2]) : '';
        $slug = basename($file, '.txt');

        $posts[] = [
            'slug' => $slug,
            'title' => $title,
            'date' => $date,
            'body' => $body
        ];
    }

    return $posts;
}

function get_post_by_slug($slug) {
    $file = __DIR__ . '/posts/' . basename($slug) . '.txt';
    if (!file_exists($file)) {
        return null;
    }
    $content = file_get_contents($file);
    $lines = explode("\n", $content, 3);
    return [
        'title' => isset($lines[0]) ? trim($lines[0]) : 'Без заголовка',
        'date' => isset($lines[1]) ? trim($lines[1]) : date('d.m.Y H:i', filemtime($file)),
        'body' => isset($lines[2]) ? trim($lines[2]) : ''
    ];
}