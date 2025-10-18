<?php
include('db_connect.php');

// Check if course ID is provided
if (!isset($_GET['id'])) {
    echo "<script>alert('⚠️ No course ID provided!'); window.location='course.php';</script>";
    exit();
}

$id = $_GET['id'];

// Fetch course data
$result = mysqli_query($conn, "SELECT * FROM course_info WHERE COURSE_ID='$id'");
if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('❌ Course not found!'); window.location='course.php';</script>";
    exit();
}

$course = mysqli_fetch_assoc($result);

// Update course
if (isset($_POST['update'])) {
    $course_name = $_POST['course_name'];
    $desc = $_POST['description'];

    $update = "UPDATE course_info SET COURSE_NAME='$course_name', DESCRIPTION='$desc' WHERE COURSE_ID='$id'";
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('✅ Course Updated Successfully!'); window.location='course.php';</script>";
    } else {
        echo "<div class='alert error'>❌ Error updating course: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Course</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f4f8;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 90%;
        max-width: 500px;
        margin: 40px auto;
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #003366;
    }

    label {
        font-weight: bold;
        margin-top: 10px;
        display: block;
        color: #003366;
    }

    input, textarea {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    button {
        width: 100%;
        padding: 10px;
        margin-top: 15px;
        border: none;
        background: #003366;
        color: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #0055cc;
    }

    .back {
        display: block;
        text-align: center;
        margin-bottom: 15px;
        background: #007bff;
        color: white;
        padding: 10px;
        border-radius: 6px;
        text-decoration: none;
    }

    .back:hover {
        background: #0056b3;
    }

    .alert {
        text-align: center;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .error {
        background: #fdecea;
        color: #c62828;
    }
</style>
</head>
<body>

<div class="container">
    <a href="course.php" class="back">⬅ Back to Courses</a>
    <h2>✏️ Edit Course</h2>

    <form method="POST">
        <label>Course Name</label>
        <input type="text" name="course_name" value="<?php echo htmlspecialchars($course['COURSE_NAME']); ?>" required>

        <label>Description</label>
        <textarea name="description" rows="3" required><?php echo htmlspecialchars($course['DESCRIPTION']); ?></textarea>

        <button type="submit" name="update">💾 Update Course</button>
    </form>
</div>

</body>
</html>
