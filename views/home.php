<?php include 'views/templates/header.php'; ?>

<h3>Welcome</h3>

<p>You are logged in as:</p>
<strong><?php echo $_SESSION['user']; ?></strong>

<p>This is a protected page.</p>

<?php include 'views/templates/footer.php'; ?>