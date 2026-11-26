
<?php
require_once "config/db.php";

$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

if ($month < 1 || $month > 12) {
    $month = (int)date('m');
}

if ($year < 2000 || $year > 2100) {
    $year = (int)date('Y');
}

$firstDay = strtotime("$year-$month-01");
$daysInMonth = (int)date('t', $firstDay);
$startDay = (int)date('w', $firstDay);

$monthName = date('F Y', $firstDay);

// Get tasks for selected month
$stmt = $conn->prepare(
    "SELECT * FROM tasks WHERE YEAR(deadline)=? AND MONTH(deadline)=?"
);
$stmt->bind_param("ii", $year, $month);
$stmt->execute();
$result = $stmt->get_result();

$tasksByDate = [];

while ($task = $result->fetch_assoc()) {
    $day = (int)date('j', strtotime($task['deadline']));
    $tasksByDate[$day][] = $task;
}

// Previous and next month
$previous = strtotime("-1 month", $firstDay);
$next = strtotime("+1 month", $firstDay);

$previousMonth = date('n', $previous);
$previousYear = date('Y', $previous);

$nextMonth = date('n', $next);
$nextYear = date('Y', $next);

// Selected date
$selectedDay = isset($_GET['day']) ? (int)$_GET['day'] : 0;

if ($selectedDay < 1 || $selectedDay > $daysInMonth) {
    $selectedDay = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>StudySync - Calendar</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <header>
        <h1>StudySync 📚</h1>
        <p>Your study calendar</p>
    </header>

    <div class="card">

        <div class="calendar-heading">
            <a href="/StudySync/calendar.php?month=<?php echo $previousMonth; ?>&year=<?php echo $previousYear; ?>">
                ❮
            </a>

            <h2><?php echo $monthName; ?></h2>

            <a href="/StudySync/calendar.php?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>">
                ❯
            </a>
        </div>

        <div class="calendar-grid">

            <?php
            $weekDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

            foreach ($weekDays as $dayName):
            ?>
                <div class="calendar-day-name">
                    <?php echo $dayName; ?>
                </div>
            <?php endforeach; ?>

            <?php for ($i = 0; $i < $startDay; $i++): ?>
                <div class="calendar-date empty-date"></div>
            <?php endfor; ?>

            <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>

                <?php
                $hasTasks = isset($tasksByDate[$day]);
                $isSelected = $selectedDay === $day;
                $isToday = ($day == date('j') && $month == date('n') && $year == date('Y'));
                ?>

                <a class="calendar-date
                    <?php echo $hasTasks ? 'has-task' : ''; ?>
                    <?php echo $isSelected ? 'selected-date' : ''; ?>
                    <?php echo $isToday ? 'today-date' : ''; ?>"
                   href="/StudySync/calendar.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>&day=<?php echo $day; ?>">

                    <span><?php echo $day; ?></span>

                    <?php if ($hasTasks): ?>
                        <small><?php echo count($tasksByDate[$day]); ?> task(s)</small>
                    <?php endif; ?>

                </a>

            <?php endfor; ?>

        </div>

        <p class="calendar-legend">
            <span>●</span> Dates with deadlines
        </p>

    </div>

    <?php if ($selectedDay > 0): ?>

        <div class="card">

            <h2>Tasks for <?php echo date('d F Y', strtotime("$year-$month-$selectedDay")); ?></h2>

            <?php if (!empty($tasksByDate[$selectedDay])): ?>

                <?php foreach ($tasksByDate[$selectedDay] as $task): ?>

                    <div class="task-item">

                        <div>
                            <h3><?php echo htmlspecialchars($task['subject']); ?></h3>

                            <p><?php echo htmlspecialchars($task['task_name']); ?></p>

                            <p class="status">
                                Status:
                                <span class="<?php echo strtolower($task['status']); ?>">
                                    <?php echo htmlspecialchars($task['status']); ?>
                                </span>
                            </p>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-message">No deadlines on this date!</p>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <a href="/StudySync/dashboard.php?filter=all" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
