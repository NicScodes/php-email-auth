<!DOCTYPE html>
<html>
<head>
    <title>Email Authentication System</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>

<header>
    <h2>Email Authentication System</h2>
    <nav>
        <a href="index.php?action=login">Login</a>
        <a href="index.php?action=register">Register</a>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="index.php?action=home">Home</a>
            <a href="index.php?action=logout">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">