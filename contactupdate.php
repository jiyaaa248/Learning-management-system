<?php
<?php include 'database.php'; ?>

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM user WHERE id = $id");
    $user = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE user SET first_name=?, last_name=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $fname, $lname, $role, $id);

    if ($stmt->execute()) {
        header("Location: cdashboard.php");
        exit();
    } else {
        echo "Error updating user";
    }
}
?>

<form method="POST">
    <h2>Edit User</h2>
    <input type="text" name="first_name" value="<?= $user['first_name'] ?>" required><br>
    <input type="text" name="last_name" value="<?= $user['last_name'] ?>" required><br>
    <select name="role">
        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="teacher" <?= $user['role'] == 'teacher' ? 'selected' : '' ?>>Teacher</option>
    </select><br>
    <button type="submit" name="update">Update</button>
</form>
