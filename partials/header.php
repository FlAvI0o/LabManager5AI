<?php
$title = $title ?? "Lab Manager";
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <div class="logo-badge">LM</div>
        <div class="logo-text">
            Lab Manager <span>v1</span>
        </div>
    </div>
    <div class="user-area">
        <?php if (isset($_SESSION["user"])): ?>
            <span class="user-name"><?= $_SESSION["user"] ?></span>
            <a class="logout-btn" href="auth/logout.php">Logout</a>
        <?php endif; ?>
    </div>
</header>

<div class="layout">