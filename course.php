<?php
include('db_connect.php');

// Add new course
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = $_POST['course_name'];
    $desc = $_POST['description'];

    $query = "INSERT INTO course_info (COURSE_NAME, DESCRIPTION) VALUES ('$course_name', '$desc')";
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert success'>✅ Course Added Successfully!</div>";
    } else {
        echo "<div class='alert error'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch all courses
$courses = mysqli_query($conn, "SELECT * FROM course_info ORDER BY COURSE_NAME ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Course Management</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f4f8;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 90%;
        max-width: 700px;
        margin: 40px auto;
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2, h3 {
        text-align: center;
        color: #003366;
        margin-bottom: 10px;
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

    table {
        width: 100%;
        margin-top: 25px;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    th {
        background: #003366;
        color: white;
    }

    .alert {
        text-align: center;
        padding: 10px;
        border-radius: 5px;
        margin: 10px 0;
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
        margin-bottom: 20px;
        background: #007bff;
        color: white;
        padding: 10px;
        border-radius: 6px;
        text-decoration: none;
    }

    .back-home:hover {
        background: #0056b3;
    }

    .btn-edit {
        background: #007bff;
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        display: inline-block;
    }

    .btn-edit:hover {
        background: #0056b3;
    }

    .actions {
        text-align: center;
    }

    h3 {
    text-align: left;
}

</style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-home">⬅ Back to Homepage</a>
    <h2>➕ Add New Course</h2>

    <form method="POST">
        <label>Course Name</label>
        <input type="text" name="course_name" required>

        <label>Description</label>
        <textarea name="description" rows="3" required></textarea>

        <button type="submit">💾 Save Course</button>
    </form>

    <h3>📘 List of Courses</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($courses)): ?>
        <tr>
            <td><?php echo $row['COURSE_ID']; ?></td>
            <td><?php echo htmlspecialchars($row['COURSE_NAME']); ?></td>
            <td><?php echo htmlspecialchars($row['DESCRIPTION']); ?></td>
            <td class="actions">
                <a href="edit_course.php?id=<?php echo $row['COURSE_ID']; ?>" class="btn-edit">✏️ Edit</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
