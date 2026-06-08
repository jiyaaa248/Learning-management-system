<?php
<?php include 'database.php'; ?>

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM user WHERE id = $id");
}

header("Location: cdashboard.php");
exit();
