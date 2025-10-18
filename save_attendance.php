<?php
include('db_connect.php');

if (isset($_POST['save'])) {
    $course_id = $_POST['course_id'];
    $status_list = $_POST['status'];
    $date = date('Y-m-d');

    foreach ($status_list as $student_id => $status) {
        $query = "INSERT INTO attendance_records (STUDENT_ID, COURSE_ID, DATE, STATUS)
                  VALUES ('$student_id', '$course_id', '$date', '$status')";
        mysqli_query($conn, $query);
    }

    header("Location: view_course.php?course_id=$course_id&view=1&msg=attendance_saved");
    exit();
}
?>
