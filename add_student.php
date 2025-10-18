<?php
include('db_connect.php');

// Fetch courses for dropdown
$courses = mysqli_query($conn, "SELECT * FROM course_info ORDER BY COURSE_NAME ASC");

// Function to generate random student ID
function generateRandomStudentID($conn) {
    do {
        $id = rand(10000, 99999);
        $check = mysqli_query($conn, "SELECT STUDENT_ID FROM student_info WHERE STUDENT_ID='$id'");
    } while (mysqli_num_rows($check) > 0);
    return $id;
}

$student_id = generateRandomStudentID($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $first = trim($_POST['first_name']);
    $middle = trim($_POST['middle_name']);
    $last = trim($_POST['last_name']);
    $age = $_POST['age'];
    $cp = $_POST['cp_number'];
    $course_id = $_POST['course_id'];
    $address = trim($_POST['address']);

    // Check for duplicate name (case-insensitive)
    $checkDuplicate = mysqli_query($conn, "SELECT * FROM student_info WHERE LOWER(FIRST_NAME)=LOWER('$first')
    AND LOWER(MIDDLE_NAME)=LOWER('$middle') AND LOWER(LAST_NAME)=LOWER('$last')");

    if (mysqli_num_rows($checkDuplicate) > 0) {
        echo "<div class='alert error'>⚠️ Student name is already exists!</div>";
    } else {
        // Insert if not duplicate
        $query = "INSERT INTO student_info 
                  (STUDENT_ID, FIRST_NAME, MIDDLE_NAME, LAST_NAME, AGE, CP_NUMBER, COURSE_ID, ADDRESS)
                  VALUES ('$student_id', '$first', '$middle', '$last', '$age', '$cp', '$course_id', '$address')";

        if (mysqli_query($conn, $query)) {
            echo "<div class='alert success'>✅ Student Added Successfully!</div>";
            $student_id = generateRandomStudentID($conn);
        } else {
            echo "<div class='alert error'>❌ Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Student</title>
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

    input, select, textarea {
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

    .alert {
        text-align: center;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .success {
        background: #e0f8e9;
        color: #2e7d32;
    }

    .error {
        background: #fdecea;
        color: #c62828;
    }

    .back-home {
        display: block;
        text-align: center;
        margin-bottom: 15px;
        background: #007bff;
        color: white;
        padding: 10px;
        border-radius: 6px;
        text-decoration: none;
    }

    .back-home:hover {
        background: #0056b3;
    }

    .desc-box {
        display: none;
        background: #f8faff;
        border-left: 4px solid #007bff;
        padding: 8px;
        margin-top: 8px;
        border-radius: 5px;
        font-size: 14px;
    }
</style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-home">⬅ Back to Homepage</a>
    <h2>➕ Add New Student</h2>

    <form method="POST">
        <label>Student ID</label>
        <input type="text" name="student_id" value="<?php echo $student_id; ?>" readonly>

        <label>First Name</label>
        <input type="text" name="first_name" required onkeypress="return /[a-zA-Z ]/i.test(event.key)">

        <label>Middle Initial</label>
        <input type="text" name="middle_name" maxlength="1" required onkeypress="return /[a-zA-Z]/i.test(event.key)">

        <label>Last Name</label>
        <input type="text" name="last_name" required onkeypress="return /[a-zA-Z ]/i.test(event.key)">

        <label>Age</label>
        <input type="number" name="age" min="1" max="100" required>

        <label>Contact Number</label>
        <input type="text" name="cp_number" maxlength="11" required 
               onkeypress="return event.charCode >= 48 && event.charCode <= 57">

        <label>Course</label>
        <select name="course_id" id="courseSelect" required onchange="showDescription()">
            <option value="" disabled selected>-- Select Course --</option>
            <?php 
            $descriptions = [];
            mysqli_data_seek($courses, 0); // reset pointer
            while ($course = mysqli_fetch_assoc($courses)): 
                $descriptions[$course['COURSE_ID']] = $course['DESCRIPTION'];
            ?>
                <option value="<?php echo $course['COURSE_ID']; ?>">
                    <?php echo htmlspecialchars($course['COURSE_NAME']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <div id="Description" class="desc-box"></div>

        <label>Address</label>
        <textarea name="address" rows="3" required></textarea>

        <button type="submit">💾 Save Student</button>
    </form>
</div>

<script>
    const descriptions = <?php echo json_encode($descriptions); ?>;

    function showDescription() {
        const select = document.getElementById('courseSelect');
        const descBox = document.getElementById('Description');
        const selected = select.value;

        if (selected && descriptions[selected]) {
            descBox.style.display = 'block';
            descBox.textContent = descriptions[selected];
        } else {
            descBox.style.display = 'none';
        }
    }
</script>

</body>
</html>
