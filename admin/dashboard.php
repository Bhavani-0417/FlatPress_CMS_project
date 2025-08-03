<?php
require_once '../includes/auth.php';
require_login();

$posts = glob("../data/posts/*.json");
?>

<h1>Admin Dashboard</h1>
<a href="create.php">+ New Post</a>
<ul>
<?php foreach ($posts as $file): 
    $post = json_decode(file_get_contents($file), true); ?>
    <li>
        <strong><?= htmlspecialchars($post['title']) ?></strong>
        [<a href="edit.php?file=<?= basename($file) ?>">Edit</a>]
    </li>
<?php endforeach; ?>
</ul>
<a href="logout.php">Logout</a>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="/flatpress/static/style.css">
</head>