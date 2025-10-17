<?php
include 'config.php';
include 'functions.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$tasks = getTasks($conn, $_SESSION['user']['id']);
?>

<?php include 'header.php'; ?>
<div class="container">
    <h2>Your Tasks</h2>
    <ul class="tasks-list">
        <?php foreach ($tasks as $task): ?>
            <li>
                <h3><?php echo $task['title']; ?></h3>
                <p><?php echo $task['description']; ?></p>
                <div class="task-actions">
                    <a href="edit_task.php?id=<?php echo $task['id']; ?>" class="button">Edit</a>
                    <a href="delete_task.php?id=<?php echo $task['id']; ?>" class="button">Delete</a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="add_task.php" class="button">Add New Task</a>
</div>
<?php include 'footer.php'; ?>
