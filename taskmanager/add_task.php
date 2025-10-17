<?php
include 'config.php';
include 'functions.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $userId = $_SESSION['user']['id'];

    if (addTask($conn, $userId, $title, $description)) {
        header("Location: tasks.php");
        exit();
    } else {
        $error = "Failed to add task!";
    }
}
?>

<?php include 'header.php'; ?>
<div class="container">
    <h2>Add Task</h2>
    <?php if (isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="title" placeholder="Task Title" required>
        <textarea name="description" placeholder="Task Description"></textarea>
        <button type="submit">Add Task</button>
    </form>
</div>
<?php include 'footer.php'; ?>
