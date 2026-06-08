<?php
include 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM contact WHERE id=$id";

    if (mysqli_query($connection, $query)) {
        header("Location: cdashboard.php");
        exit();
    } else {
        echo "Delete failed: " . mysqli_error($connection);
    }
}
?>
