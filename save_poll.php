<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['poll_option'])) {
    $option = mysqli_real_escape_string($connection, $_POST['poll_option']);

    // Temporary static user_id, replace with $_SESSION['user_id'] in real use
    $query = "INSERT INTO poll_votes (user_id, `option`, voted_at) VALUES (1, '$option', NOW())";

    if (mysqli_query($connection, $query)) {
        header("Location: poll.php?success=1");
    } else {
        echo "Error saving vote: " . mysqli_error($connection);
    }
} else {
    header("Location: poll.php?error=1");
}
?>
