
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/db.php";

// Toggle task status
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];

    $stmt = $conn->prepare(
        "UPDATE tasks SET status = IF(status='Pending','Completed','Pending') WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: /StudySync/dashboard.php");
    exit();
}

// Delete task
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: /StudySync/dashboard.php");
    exit();
}

// Update task
if (isset($_POST['update_task'])) {
    $id = (int)$_POST['task_id'];
    $subject = trim($_POST['subject']);
    $task_name = trim($_POST['task_name']);
    $deadline = $_POST['deadline'];

    $stmt = $conn->prepare(
        "UPDATE tasks SET subject=?, task_name=?, deadline=? WHERE id=?"
    );
    $stmt->bind_param("sssi", $subject, $task_name, $deadline, $id);
    $stmt->execute();

    header("Location: /StudySync/dashboard.php");
    exit();
}

// Add task
if (isset($_POST['add_task'])) {
    $subject = trim($_POST['subject']);
    $task_name = trim($_POST['task_name']);
    $deadline = $_POST['deadline'];

    $stmt = $conn->prepare(
        "INSERT INTO tasks (subject, task_name, deadline) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $subject, $task_name, $deadline);
    $stmt->execute();

    header("Location: /StudySync/dashboard.php");
    exit();
}

// Get task for editing
$editTask = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editTask = $stmt->get_result()->fetch_assoc();
}

// Dashboard counts
$totalTasks = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks"
)->fetch_assoc()['total'];

$completedTasks = $conn->query(
    "SELECT COUNT(*) AS total FROM tasks WHERE status='Completed'"
)->fetch_assoc()['total'];

$pendingTasks = $totalTasks - $completedTasks;

$progress = $totalTasks > 0
    ? round(($completedTasks / $totalTasks) * 100)
    : 0;

// Subject-wise progress
$subjects = $conn->query(
    "SELECT subject,
    COUNT(*) AS total,
    SUM(status='Completed') AS completed,
    SUM(status='Pending') AS pending
    FROM tasks
    GROUP BY subject
    ORDER BY subject ASC"
);

// Task filters
$filter = $_GET['filter'] ?? 'all';

if ($filter === 'pending') {
    $result = $conn->query(
        "SELECT * FROM tasks WHERE status='Pending' ORDER BY deadline ASC"
    );
} elseif ($filter === 'completed') {
    $result = $conn->query(
        "SELECT * FROM tasks WHERE status='Completed' ORDER BY deadline ASC"
    );
} else {
    $filter = 'all';
    $result = $conn->query(
        "SELECT * FROM tasks ORDER BY deadline ASC"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StudySync - Study Planner</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <header>
        <h1>StudySync 📚</h1>
        <p>Your personal study planner</p>
    </header>

    <!-- Dashboard -->
    <div class="dashboard">

        <div class="card">
            <h3>Total Tasks</h3>
            <h2><?php echo $totalTasks; ?></h2>
        </div>

        <div class="card">
            <h3>Completed</h3>
            <h2><?php echo $completedTasks; ?></h2>
        </div>

        <div class="card">
            <h3>Pending</h3>
            <h2><?php echo $pendingTasks; ?></h2>
        </div>

    </div>

    <!-- Overall Progress -->
    <div class="card progress-card">

        <h3>Overall Progress</h3>
        <h2><?php echo $progress; ?>%</h2>

        <div class="progress-bar">
            <div class="progress-fill"
                 style="width: <?php echo $progress; ?>%;">
            </div>
        </div>

    </div>

    <!-- Subject-wise Progress -->
    <div class="card">

        <h2>Subject-wise Progress 📊</h2>

        <?php if ($subjects->num_rows > 0): ?>

            <div class="subject-list">

                <?php while ($subject = $subjects->fetch_assoc()): ?>

                    <div class="subject-item">

                        <h3>
                            <?php echo htmlspecialchars($subject['subject']); ?>
                        </h3>

                        <div class="subject-stats">

                            <span>
                                Total: <?php echo $subject['total']; ?>
                            </span>

                            <span class="done-text">
                                Done: <?php echo $subject['completed']; ?>
                            </span>

                            <span class="pending-text">
                                Pending: <?php echo $subject['pending']; ?>
                            </span>

                        </div>

                        <div class="progress-bar">

                            <div class="progress-fill"
                                 style="width: <?php echo round(($subject['completed'] / $subject['total']) * 100); ?>%;">
                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <p class="empty-message">
                Add your first task to see subject progress!
            </p>

        <?php endif; ?>

    </div>

    <!-- Add or Edit Task -->
    <div class="card">

        <h2>
            <?php echo $editTask ? 'Edit Study Task' : 'Add New Study Task'; ?>
        </h2>

        <form method="POST" action="dashboard.php">

            <?php if ($editTask): ?>

                <input type="hidden" name="task_id"
                       value="<?php echo $editTask['id']; ?>">

            <?php endif; ?>

            <label>Subject Name</label>

            <input type="text"
                   name="subject"
                   placeholder="Example: Computer Graphics"
                   value="<?php echo htmlspecialchars($editTask['subject'] ?? ''); ?>"
                   required>

            <label>Task Name</label>

            <input type="text"
                   name="task_name"
                   placeholder="Example: Complete Unit 2"
                   value="<?php echo htmlspecialchars($editTask['task_name'] ?? ''); ?>"
                   required>

            <label>Deadline</label>

            <input type="date"
                   name="deadline"
                   value="<?php echo htmlspecialchars($editTask['deadline'] ?? ''); ?>"
                   required>

            <?php if ($editTask): ?>

                <button type="submit" name="update_task">
                    Update Task
                </button>

                <a href="dashboard.php" class="cancel-btn">
                    Cancel
                </a>

            <?php else: ?>

                <button type="submit" name="add_task">
                    Add Task
                </button>

            <?php endif; ?>

        </form>

    </div>

    <!-- My Study Tasks -->
    <div class="card">

        <h2>My Study Tasks</h2>

        <div class="filters">

            <a href="dashboard.php?filter=all"
               class="<?php echo $filter === 'all' ? 'active' : ''; ?>">
                All Tasks
            </a>

            <a href="dashboard.php?filter=pending"
               class="<?php echo $filter === 'pending' ? 'active' : ''; ?>">
                Pending
            </a>

            <a href="dashboard.php?filter=completed"
               class="<?php echo $filter === 'completed' ? 'active' : ''; ?>">
                Completed
            </a>

        </div>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($task = $result->fetch_assoc()): ?>

                <div class="task-item">

                    <div>

                        <h3>
                            <?php echo htmlspecialchars($task['subject']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($task['task_name']); ?>
                        </p>

                        <small>
                            Deadline:
                            <?php echo htmlspecialchars($task['deadline'] ?? 'No deadline'); ?>
                        </small>

                        <p class="status">

                            Status:

                            <span class="<?php echo strtolower($task['status']); ?>">
                                <?php echo htmlspecialchars($task['status']); ?>
                            </span>

                        </p>

                    </div>

                    <div class="task-buttons">

                        <a href="dashboard.php?edit=<?php echo $task['id']; ?>"
                           class="edit-btn">
                            Edit
                        </a>

                        <a href="dashboard.php?toggle=<?php echo $task['id']; ?>"
                           class="complete-btn">

                            <?php
                            echo $task['status'] === 'Completed'
                                ? 'Mark Pending'
                                : 'Mark Completed';
                            ?>

                        </a>

                        <a href="dashboard.php?delete=<?php echo $task['id']; ?>"
                           class="delete-btn"
                           onclick="return confirm('Are you sure you want to delete this task?')">

                            Delete

                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="empty-message">
                No tasks found in this section!
            </p>

        <?php endif; ?>

    </div>

    <!-- Calendar Link -->
    <div class="card">

        <h2>Plan Your Schedule 📅</h2>

        <p>View your upcoming deadlines in the calendar.</p>

        <a href="calendar.php" class="back-btn">
            Open Calendar
        </a>

    </div>

</div>

</body>
</html>
