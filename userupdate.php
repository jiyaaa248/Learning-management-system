<?php
include 'database.php';

if (!isset($_GET['id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$user = null;

// Fetch user data
$result = mysqli_query($connection, "SELECT * FROM user WHERE id = $id");
if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "User not found!";
    exit();
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = mysqli_real_escape_string($connection, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($connection, $_POST['last_name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $role = mysqli_real_escape_string($connection, $_POST['role']);

    $update_query = "UPDATE user SET first_name='$first_name', last_name='$last_name', email='$email', role='$role' WHERE id=$id";
    if (mysqli_query($connection, $update_query)) {
        header("Location: user.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Update User</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f9f9f9; }
    form { max-width: 400px; margin: 0 auto; background: white; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 10px;}
    label { display: block; margin-top: 15px; }
    input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
    button { margin-top: 20px; padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;}
  </style>
</head>
<body>

<h2>Update User</h2>

<form method="POST" action="">
  <label>First Name</label>
  <input type="text" name="first_name" required value="<?php echo htmlspecialchars($user['first_name']); ?>" />

  <label>Last Name</label>
  <input type="text" name="last_name" required value="<?php echo htmlspecialchars($user['last_name']); ?>" />

  <label>Email</label>
  <input type="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>" />

  <label>Role</label>
  <select name="role" required>
    <option value="admin" <?php if ($user['role'] === 'admin') echo 'selected'; ?>>Admin</option>
    <option value="teacher" <?php if ($user['role'] === 'teacher') echo 'selected'; ?>>Teacher</option>
    <option value="student" <?php if ($user['role'] === 'student') echo 'selected'; ?>>Student</option>
  </select>

  <button type="submit">Update User</button>
</form>

</body>
</html>
