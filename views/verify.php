<?php include 'views/templates/header.php'; ?>

<h3>Email Verification</h3>

<?php if ($message === true): ?>
    <p class="success">Account verified successfully!</p>
    <a href="index.php?action=login">Login Here</a>
<?php else: ?>
    <p class="error">Invalid or expired verification link.</p>
<?php endif; ?>

<?php include 'views/templates/footer.php'; ?>