<?php
session_start();
?>

<?php include 'header.php'; ?>
<div class="container">
    <h2>Welcome to Task Manager</h2>
    <div class="button-group">
        <?php if (isset($_SESSION['user'])): ?>
            <p>Hello, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>!</p>
            <a href="tasks.php" class="button">View your tasks</a>
        <?php else: ?>
            <div class="center-buttons">
                <a href="login.php" class="button">Login</a>
                <a href="register.php" class="button">Register</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>
