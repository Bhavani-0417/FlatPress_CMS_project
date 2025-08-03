<?php
require_once '../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if ($title && $content) {
        $slug = strtolower(str_replace(' ', '-', $title)) . '-' . time();
        $post = [
            'title' => $title,
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s')
        ];
        file_put_contents("../data/posts/$slug.json", json_encode($post, JSON_PRETTY_PRINT));
        header('Location: dashboard.php');
        exit;
    }
}
?>

<h2>Create New Post</h2>
<form method="POST">
    <input name="title" placeholder="Post Title" required><br><br>
    <textarea name="content" rows="10" cols="60" placeholder="Post Content" required></textarea><br><br>
    <button type="submit">Publish</button>
</form>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="/flatpress/static/style.css">
</head>