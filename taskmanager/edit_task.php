<?php
include 'config.php';
include 'functions.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: tasks.php");
    exit();
}

$taskId = $_GET['id'];
$task = getTask($conn, $taskId);

if (!$task || $task['user_id'] != $_SESSION['user']['id']) {
    header("Location: tasks.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    if (updateTask($conn, $taskId, $title, $description)) {
        header("Location: tasks.php");
        exit();
    } else {
        $error = "Failed to update task!";
    }
}
?>

<?php include 'header.php'; ?>
<div class="container">
    <h2>Edit Task</h2>
    <?php if (isset($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="title" placeholder="Task Title" value="<?php echo $task['title']; ?>" required>
        <textarea name="description" placeholder="Task Description"><?php echo $task['description']; ?></textarea>
        <button type="submit">Update Task</button>
    </form>
</div>
<?php include 'footer.php'; ?>
