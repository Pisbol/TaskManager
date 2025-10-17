<?php
include 'config.php';
include 'functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (registerUser($conn, $username, $password)) {
        header("Location: login.php");
    } else {
        $error = "Registration failed!";
    }
}
?>

<?php include 'header.php'; ?>
<div class="container">
    <h2>Register</h2>
    <?php if (isset($error)): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
</div>
<?php include 'footer.php'; ?>
