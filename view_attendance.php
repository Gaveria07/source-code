<?php
include('db_connect.php');

if (!isset($_GET['course_id'])) {
    header("Location: view_course.php");
    exit();
}

$course_id = $_GET['course_id'];

// Fetch course name
$course_query = mysqli_query($conn, "SELECT COURSE_NAME FROM course_info WHERE COURSE_ID='$course_id'");
$course = mysqli_fetch_assoc($course_query);
$course_name = $course ? $course['COURSE_NAME'] : 'Unknown Course';

// Selected date
$selected_date = isset($_GET['date']) ? $_GET['date'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Records - <?= htmlspecialchars($course_name) ?></title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f7fa;
        margin: 0;
        padding: 20px;
    }
    .container {
        background: #fff;
        width: 90%;
        max-width: 950px;
        margin: auto;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        position: relative;
    }
    h2 {
        text-align: center;
        color: #003366;
        margin-bottom: 20px;
    }
    form {
        text-align: center;
        margin-bottom: 20px;
    }
    input[type="date"] {
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    th, td {
        border: 1px solid #ccc;
        text-align: center;
        padding: 10px;
    }
    th {
        background-color: #003366;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .back {
        position: absolute;
        right: 25px;
        top: 25px;
        background-color: #003366;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
    }
    .back:hover {
        background-color: #00509e;
    }
    h3 {
        margin-top: 40px;
        text-align: center;
        color: #003366;
    }
</style>
</head>
<body>
<div class="container">

    <!-- Back button at the top-right -->
    <a href="view_course.php" class="back">⬅ Back to Courses</a>

    <h2>📅 Attendance Records - <?= htmlspecialchars($course_name) ?></h2>

    <!-- Date Picker -->
    <form method="GET" action="">
        <input type="hidden" name="course_id" value="<?= htmlspecialchars($course_id) ?>">
        <label for="date"><strong>Select Date:</strong></label>
        <input type="date" name="date" id="date" value="<?= htmlspecialchars($selected_date) ?>" onchange="this.form.submit()">
    </form>

    <?php if (!empty($selected_date)): ?>
        <?php
        // Fetch attendance for the selected date
        $query = "
            SELECT s.STUDENT_ID, s.FIRST_NAME, s.MIDDLE_NAME, s.LAST_NAME, a.DATE, a.STATUS
            FROM student_info s LEFT JOIN attendance_records a ON s.STUDENT_ID = a.STUDENT_ID 
            AND a.COURSE_ID = '$course_id' AND a.DATE = '$selected_date'
            WHERE s.COURSE_ID = '$course_id' ORDER BY s.LAST_NAME ASC";

        $records = mysqli_query($conn, $query);
        ?>

        <?php if (mysqli_num_rows($records) > 0): ?>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Status</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($records)): ?>
                    <?php 
                        $mid = $row['MIDDLE_NAME'] ? $row['MIDDLE_NAME'] . '. ' : ''; 
                        $date = $row['DATE'] ? date("M d, Y", strtotime($row['DATE'])) : '—';
                        $status = $row['STATUS'] ? $row['STATUS'] : 'No Record';
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($date) ?></td>
                        <td><?= htmlspecialchars($row['STUDENT_ID']) ?></td>
                        <td><?= htmlspecialchars($row['FIRST_NAME'] . ' ' . $mid . $row['LAST_NAME']) ?></td>
                        <td><?= htmlspecialchars($status) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center; color:red; font-weight:bold;">No attendance records found for this date.</p>
        <?php endif; ?>

        <!-- Show Total Summary (All Dates) -->
        <h3>📊 Total Attendance Summary</h3>
        <?php
        $summary_query = "
            SELECT s.STUDENT_ID, s.FIRST_NAME, s.MIDDLE_NAME, s.LAST_NAME,
            COUNT(CASE WHEN a.STATUS = 'Present' THEN 1 END) AS TotalPresent,
            COUNT(CASE WHEN a.STATUS = 'Absent' THEN 1 END) AS TotalAbsent
            FROM student_info s LEFT JOIN attendance_records a ON s.STUDENT_ID = a.STUDENT_ID AND a.COURSE_ID = '$course_id'
            WHERE s.COURSE_ID = '$course_id' GROUP BY s.STUDENT_ID ORDER BY s.LAST_NAME ASC";

        $summary = mysqli_query($conn, $summary_query);
        ?>

        <?php if (mysqli_num_rows($summary) > 0): ?>
            <table>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Total Present</th>
                    <th>Total Absent</th>
                </tr>
                <?php while ($s = mysqli_fetch_assoc($summary)): ?>
                    <?php $mid = $s['MIDDLE_NAME'] ? $s['MIDDLE_NAME'] . '. ' : ''; ?>
                    <tr>
                        <td><?= htmlspecialchars($s['STUDENT_ID']) ?></td>
                        <td><?= htmlspecialchars($s['FIRST_NAME'] . ' ' . $mid . $s['LAST_NAME']) ?></td>
                        <td><?= $s['TotalPresent'] ?></td>
                        <td><?= $s['TotalAbsent'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>

    <?php else: ?>
        <p style="text-align:center; color:gray;">Please select a date to view attendance records.</p>
    <?php endif; ?>

</div>
</body>
</html>