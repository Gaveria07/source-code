<?php
include('db_connect.php');

// ===== DELETE STUDENT =====
if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $course_param = isset($_GET['course_id']) ? '&course_id=' . urlencode($_GET['course_id']) : '';

    $query = "DELETE FROM student_info WHERE STUDENT_ID = '$delete_id'";
    if (mysqli_query($conn, $query)) {
        header("Location: view_course.php?msg=deleted{$course_param}");
        exit();
    } else {
        $error_message = urlencode(mysqli_error($conn));
        header("Location: view_course.php?msg=error&err={$error_message}{$course_param}");
        exit();
    }
}

// ===== SAVE ATTENDANCE =====
if (isset($_POST['save_attendance'])) {
    if (empty($_POST['course_id'])) {
        header("Location: view_course.php?msg=error&err=" . urlencode("Missing course_id"));
        exit();
    }

    if (empty($_POST['attendance']) || !is_array($_POST['attendance'])) {
        header("Location: view_course.php?msg=error&err=" . urlencode("No attendance data submitted"));
        exit();
    }

    $course_id = mysqli_real_escape_string($conn, $_POST['course_id']);
    $date = date('Y-m-d');

    foreach ($_POST['attendance'] as $student_id => $status) {
        $student_id = mysqli_real_escape_string($conn, $student_id);
        $status = mysqli_real_escape_string($conn, $status);

        $check = mysqli_query(
            $conn,
            "SELECT * FROM attendance 
             WHERE STUDENT_ID='$student_id' 
             AND COURSE_ID='$course_id' 
             AND DATE='$date'"
        );

        if ($check && mysqli_num_rows($check) > 0) {
            mysqli_query(
                $conn,
                "UPDATE attendance 
                 SET STATUS='$status' 
                 WHERE STUDENT_ID='$student_id' 
                 AND COURSE_ID='$course_id' 
                 AND DATE='$date'"
            );
        } else {
            mysqli_query(
                $conn,
                "INSERT INTO attendance (STUDENT_ID, COURSE_ID, STATUS, DATE) 
                 VALUES ('$student_id','$course_id','$status','$date')"
            );
        }
    }

    header("Location: view_course.php?msg=attendance_saved&course_id=" . urlencode($course_id));
    exit();
}

// ===== FETCH COURSES =====
$courses = mysqli_query($conn, "SELECT * FROM course_info ORDER BY COURSE_NAME ASC");

$selected_course = '';
$students = null;
$total_students = 0;
$message = '';
$message_type = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') {
        $message = "✅ Student deleted successfully!";
        $message_type = 'success';
    } elseif ($_GET['msg'] === 'attendance_saved') {
        $message = "✅ Attendance saved successfully!";
        $message_type = 'success';
    } elseif ($_GET['msg'] === 'error' && isset($_GET['err'])) {
        $message = "❌ Error: " . urldecode($_GET['err']);
        $message_type = 'error';
    }
}

// Detect selected course automatically (no View button)
if (isset($_POST['course_id'])) {
    $selected_course = mysqli_real_escape_string($conn, $_POST['course_id']);
} elseif (isset($_GET['course_id'])) {
    $selected_course = mysqli_real_escape_string($conn, $_GET['course_id']);
}

if (!empty($selected_course)) {
    $students = mysqli_query(
        $conn,
        "SELECT s.*, c.COURSE_NAME 
         FROM student_info s
         INNER JOIN course_info c 
         ON s.COURSE_ID = c.COURSE_ID
         WHERE s.COURSE_ID = '$selected_course'
         ORDER BY s.LAST_NAME ASC"
    );

    if ($students) {
        $total_students = mysqli_num_rows($students);
    } else {
        $message = "❌ Error fetching students: " . mysqli_error($conn);
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Course | Student Information System</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f7fa;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 95%;
        max-width: 950px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    h2 {
        text-align: center;
        color: #003366;
        margin-bottom: 20px;
    }

    form {
        text-align: center;
        margin-bottom: 18px;
    }

    select {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        margin-right: 8px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px 8px;
        text-align: center;
        font-size: 14px;
        vertical-align: middle;
    }

    th {
        background: #003366;
        color: #fff;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    .btn {
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 5px;
        font-size: 13px;
        color: #fff;
        display: inline-block;
    }

    .edit { background: #007bff; }
    .delete { background: #d9534f; }
    .view { background: #28a745; }

    .message {
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 12px;
        font-weight: bold;
        text-align: center;
    }

    .message.success {
        background: #e6ffed;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message.error {
        background: #ffecec;
        color: #8b1e1e;
        border: 1px solid #f5c6cb;
    }

    .total-top {
        text-align: right;
        font-weight: bold;
        margin-bottom: 10px;
        color: #003366;
    }

    .status-radio {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .back {
        display: inline-block;
        margin-bottom: 12px;
        color: #003366;
        text-decoration: none;
        font-weight: bold;
    }

    .save-all {
        display: block;
        width: 220px;
        margin: 20px auto 0;
        padding: 10px;
        background: #28a745;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 15px;
        cursor: pointer;
    }

    .save-all:hover {
        background: #218838;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
    }
</style>
</head>
<body>
<div class="container">

    <a href="index.php" class="back">⬅ Back to Homepage</a>
    <h2>📘 View Students by Course</h2>

    <?php if ($message): ?>
        <div class="message <?php echo ($message_type === 'success') ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- Auto load students when selecting course -->
    <form method="POST" action="view_course.php">
        <select name="course_id" required onchange="this.form.submit()">
            <option value="" disabled <?php echo ($selected_course === '') ? 'selected' : ''; ?>>
                -- Select Course --
            </option>
            <?php
            if ($courses) mysqli_data_seek($courses, 0);
            while ($c = mysqli_fetch_assoc($courses)) {
                $sel = ($c['COURSE_ID'] == $selected_course) ? 'selected' : '';
                echo '<option value="' . htmlspecialchars($c['COURSE_ID']) . '" ' . $sel . '>' .
                     htmlspecialchars($c['COURSE_NAME']) . '</option>';
            }
            ?>
        </select>
    </form>

    <?php if ($students && $total_students > 0): ?>
        <div class="total-top">👨‍🎓 Total Students: <?php echo $total_students; ?></div>

        <form method="POST" action="view_course.php">
            <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($selected_course); ?>">

            <table>
                <tr>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Age</th>
                    <th>Contact</th>
                    <th>Course</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($students)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['STUDENT_ID']); ?></td>
                        <td>
                            <?php
                                $mid = $row['MIDDLE_NAME'] ? $row['MIDDLE_NAME'] . '. ' : '';
                                echo htmlspecialchars($row['FIRST_NAME'] . ' ' . $mid . $row['LAST_NAME']);
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['AGE']); ?></td>
                        <td><?php echo htmlspecialchars($row['CP_NUMBER']); ?></td>
                        <td><?php echo htmlspecialchars($row['COURSE_NAME']); ?></td>
                        <td><?php echo htmlspecialchars($row['ADDRESS']); ?></td>
                        <td>
                            <div class="status-radio">
                                <label><input type="radio" name="attendance[<?php echo $row['STUDENT_ID']; ?>]" value="Present" required> Present</label>
                                <label><input type="radio" name="attendance[<?php echo $row['STUDENT_ID']; ?>]" value="Absent"> Absent</label>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a class="btn edit" href="edit_student.php?id=<?php echo urlencode($row['STUDENT_ID']); ?>">Edit</a>
                                <a class="btn delete" href="view_course.php?delete=<?php echo urlencode($row['STUDENT_ID']); ?>&course_id=<?php echo urlencode($selected_course); ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <button type="submit" name="save_attendance" class="save-all">💾 Save All Attendance</button>
            <a href="view_attendance.php?course_id=<?php echo urlencode($selected_course); ?>" class="btn view" style="margin: 20px auto; display: block; width: 220px; text-align: center;">📄 View Attendance Records</a>
        </form>

    <?php elseif (!empty($selected_course)): ?>
        <p style="text-align:center; color:#d9534f; font-weight:bold;">⚠️ No students found for this course.</p>
    <?php endif; ?>

</div>
</body>
</html>
