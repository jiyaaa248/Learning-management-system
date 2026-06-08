<?php
include 'database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    $query = "DELETE FROM user WHERE id = $id";

    if (mysqli_query($connection, $query)) {
        header("Location: user.php");
        exit();
    } else {
        echo "Delete failed: " . mysqli_error($connection);
    }
} else {
    header("Location: user.php");
    exit();
}
?>
