<?php
include 'database.php'; // assumes connection is in this file

$success = "";
$error = "";

if (isset($_POST['add_course'])) {
    $course_name = mysqli_real_escape_string($connection, $_POST['course_name']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);

    $query = "INSERT INTO courses (course_name, description) VALUES ('$course_name', '$description')";

    if (mysqli_query($connection, $query)) {
        $success = "Course added successfully!";
    } else {
        $error = "Failed to add course: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6fc;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            background: white;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 16px;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 6px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Course</h2>

        <?php if ($success): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Course Name:</label>
            <input type="text" name="course_name" required>

            <label>Description:</label>
            <textarea name="description" required></textarea>

            <input type="submit" name="add_course" value="Add Course">
        </form>
    </div>
</body>
</html>
