<?php
include('db_connect.php');

if (!isset($_GET['id'])) {
    echo "<script>alert('⚠️ No student ID provided!'); window.location.href='index.php';</script>";
    exit();
}

$student_id = mysqli_real_escape_string($conn, $_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM student_info WHERE STUDENT_ID = '$student_id'");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    echo "<script>alert('⚠️ Student not found!'); window.location.href='index.php';</script>";
    exit();
}

// Update student info
if (isset($_POST['update'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $mname = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $cp = mysqli_real_escape_string($conn, $_POST['cp_number']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $course_id = mysqli_real_escape_string($conn, $_POST['course_id']);

    $query = "UPDATE student_info SET FIRST_NAME='$fname', MIDDLE_NAME='$mname', 
    LAST_NAME='$lname', AGE='$age', CP_NUMBER='$cp', ADDRESS='$address', 
    COURSE_ID='$course_id' WHERE STUDENT_ID='$student_id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Student updated successfully!'); window.location.href='view_course.php?view=1&course_id=$course_id';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Update failed: " . mysqli_error($conn) . "');</script>";
    }
}

$courses = mysqli_query($conn, "SELECT * FROM course_info ORDER BY COURSE_NAME ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Student | Student Information System</title>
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
        margin: 50px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #003366;
        margin-bottom: 25px;
    }
    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    label {
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }
    input, select, textarea {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        width: 100%;
        box-sizing: border-box;
    }
    button {
        background: #003366;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        margin-top: 10px;
    }
    button:hover {
        background: #0056b3;
    }
    .back {
        display: inline-block;
        text-decoration: none;
        color: #003366;
        font-weight: bold;
        margin-bottom: 10px;
    }
</style>
<script>
// Allow only digits in Contact Number
function NumbersOnly(e) {
    const char = e.which ? e.which : e.keyCode;
    if (char < 48 || char > 57) {
        e.preventDefault();
    }
}

// Allow only letters and space in name fields
function LettersOnly(e) {
    const char = String.fromCharCode(e.which);
    if (!/[a-zA-Z\s]/.test(char)) {
        e.preventDefault();
    }
}
</script>
</head>
<body>
<div class="container">
    <a href="index.php" class="back">🏠 Back to Homepage</a>
    <h2>✏️ Edit Student Information</h2>

    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" onkeypress="LettersOnly(event)" value="<?php echo htmlspecialchars($student['FIRST_NAME']); ?>" required>

        <label>Middle Initial:</label>
        <input type="text" name="middle_name" maxlength="1" onkeypress="LettersOnly(event)" value="<?php echo htmlspecialchars($student['MIDDLE_NAME']); ?>">

        <label>Last Name:</label>
        <input type="text" name="last_name" onkeypress="(event)" value="<?php echo htmlspecialchars($student['LAST_NAME']); ?>" required>

        <label>Age:</label>
        <input type="number" name="age" min="1" value="<?php echo htmlspecialchars($student['AGE']); ?>" required>

        <label>Contact Number:</label>
        <input type="text" name="cp_number" maxlength="11" onkeypress="NumbersOnly(event)" value="<?php echo htmlspecialchars($student['CP_NUMBER']); ?>" required>

        <label>Address:</label>
        <textarea name="address" rows="2" required><?php echo htmlspecialchars($student['ADDRESS']); ?></textarea>

        <label>Course:</label>
        <select name="course_id" required>
            <option value="" disabled>-- Select Course --</option>
            <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                <option value="<?php echo htmlspecialchars($c['COURSE_ID']); ?>" 
                    <?php echo ($c['COURSE_ID'] == $student['COURSE_ID']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['COURSE_NAME']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" name="update">💾 Update Student</button>
    </form>
</div>
</body>
</html>
