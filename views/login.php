<?php include 'views/templates/header.php'; ?>

<h3>Login</h3>

<?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

<form method="POST">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
</form>

<?php include 'views/templates/footer.php'; ?>