<?php 
session_start(); // start session
$conn = new mysqli("localhost", "root", "", "lms");

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    die("Access denied. Please login first.");
}

$role = $_SESSION['role'];

// ✅ Teacher can mark attendance
if ($role === 'teacher' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    foreach ($_POST['status'] as $student_id => $status) {
        $course_id = null; // adjust as needed
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, course_id, date, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $student_id, $course_id, $date, $status);
        $stmt->execute();
    }
    echo "<p class='success-msg'>Attendance marked successfully!</p>";
}

// ✅ Fetch students with role = 'user' only
$students = $conn->query("SELECT * FROM user WHERE role = 'user'");

// ✅ Optional: View attendance report
if (isset($_GET['id']) && $role === 'user') {
    $student_id = intval($_GET['id']);

    $result = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE student_id = $student_id");
    $total_days = $result->fetch_assoc()['total'];

    $result = $conn->query("SELECT COUNT(*) as present FROM attendance WHERE student_id = $student_id AND status = 'Present'");
    $present_days = $result->fetch_assoc()['present'];

    $percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;

    echo "<h3>Attendance Report for Student ID: $student_id</h3>";
    echo "<p>Total Attendance Days: $total_days</p>";
    echo "<p>Present Days: $present_days</p>";
    echo "<p>Attendance Percentage: $percentage%</p><hr>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Attendance Management</title>
<style>
    /* Reset and base styles */
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6b8dd6, #b2d4ff);
        color: #333;
        margin: 0;
        padding: 30px;
        min-height: 100vh;
    }

    /* Page title */
    h2, h3 {
        background: rgba(255, 255, 255, 0.85);
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        max-width: 600px;
        margin-bottom: 25px;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        user-select: none;
    }

    /* Success message */
    .success-msg {
        max-width: 600px;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 12px 18px;
        border-radius: 6px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }

    /* Table styling */
    table {
        border-collapse: collapse;
        width: 100%;
        max-width: 700px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
        margin-bottom: 25px;
    }
    th, td {
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid #eaeaea;
        font-size: 1rem;
        user-select: none;
    }
    th {
        background-color: #4a90e2;
        color: #fff;
        font-weight: 600;
    }
    tr:hover {
        background-color: #f0f7ff;
    }

    /* Form and input styles */
    form {
        max-width: 700px;
        background: rgba(255, 255, 255, 0.9);
        padding: 20px 25px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgb(0 0 0 / 0.15);
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 12px;
        font-size: 1.1rem;
        user-select: none;
    }
    input[type="date"] {
        padding: 8px 12px;
        font-size: 1rem;
        border: 1.5px solid #4a90e2;
        border-radius: 6px;
        transition: border-color 0.3s ease;
        outline: none;
    }
    input[type="date"]:focus {
        border-color: #003c8f;
    }

    /* Radio buttons */
    input[type="radio"] {
        transform: scale(1.2);
        margin-right: 6px;
        cursor: pointer;
    }

    /* Button styling */
    button[type="submit"] {
        background-color: #4a90e2;
        color: white;
        border: none;
        padding: 14px 28px;
        font-size: 1.1rem;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 700;
        transition: background-color 0.3s ease;
        user-select: none;
        display: block;
        margin: 0 auto;
        margin-top: 15px;
        box-shadow: 0 6px 10px rgb(74 144 226 / 0.6);
    }
    button[type="submit"]:hover {
        background-color: #003c8f;
        box-shadow: 0 8px 20px rgb(0 60 143 / 0.8);
    }

    /* Message for users */
    p {
        max-width: 600px;
        background: rgba(255, 255, 255, 0.85);
        padding: 18px 22px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        max-width: 600px;
        margin: 30px auto 0 auto;
        text-align: center;
        user-select: none;
    }
</style>
</head>
<body>

<?php if ($role === 'teacher'): ?>
<!-- ✅ Attendance Form for Teacher -->
<h2>Mark Attendance</h2>
<form method="POST">
    <label>Date: <input type="date" name="date" required></label><br>
    <table>
        <thead>
            <tr><th>Name</th><th>Present</th><th>Absent</th></tr>
        </thead>
        <tbody>
        <?php while ($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                <td><input type="radio" name="status[<?= $row['id'] ?>]" value="Present" required></td>
                <td><input type="radio" name="status[<?= $row['id'] ?>]" value="Absent"></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <button type="submit">Submit Attendance</button>
</form>

<?php elseif ($role === 'user'): ?>
    <p>Welcome, student. You can view your attendance records only.</p>
<?php else: ?>
    <p>Access restricted. Only teachers or students allowed.</p>
<?php endif; ?>

</body>
</html>
