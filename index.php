<?php
$posts = glob(__DIR__ . '/data/posts/*.json');
usort($posts, function($a, $b) {
    return filemtime($b) - filemtime($a);
});
?>

<!DOCTYPE html>
<html>
<head>
    <title>FlatPress Blog</title>
    <link rel="stylesheet" href="/flatpress/static/style.css">
</head>
<body>
    <h1>📰 FlatPress</h1>
    <p>Welcome to a lightweight PHP blog CMS — no MySQL required!</p>
    <hr>

    <?php if (empty($posts)): ?>
        <p>No posts yet. Check back soon!</p>
    <?php else: ?>
        <?php foreach ($posts as $file): 
            $post = json_decode(file_get_contents($file), true);
        ?>
            <div class="post">
                <h2>
                    <a href="post.php?file=<?= urlencode(basename($file)) ?>">
                        <?= htmlspecialchars($post['title']) ?>
                    </a>
                </h2>
                <small>📅 <?= $post['created_at'] ?></small>
                <p><?= nl2br(htmlspecialchars(substr($post['content'], 0, 200))) ?>...</p>
                <hr>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
