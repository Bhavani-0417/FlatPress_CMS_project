<?php
if (!isset($_GET['file'])) {
    die("❌ No post specified.");
}

$filepath = __DIR__ . '/data/posts/' . basename($_GET['file']);

if (!file_exists($filepath)) {
    die("❌ Post not found.");
}

$post = json_decode(file_get_contents($filepath), true);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link rel="stylesheet" href="/flatpress/static/style.css">
</head>
<body>
    <a href="index.php">← Back to blog</a>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <small>📅 <?= $post['created_at'] ?></small>
    <hr>
    <div>
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>
</body>
</html>
