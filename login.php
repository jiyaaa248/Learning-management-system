<?php

session_start();
require_once("connection.php");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["first_name"] = $user["first_name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            // Redirect by role
            if ($user["role"] === "admin") {
                header("Location: adminhome.php");
            } elseif ($user["role"] === "teacher") {
                header("Location: teacherhome.php");
            } else {
                header("Location: studenthome.php");
            }
            exit();
        } else {
            header("Location: index.php?error=invalid_password");
            exit();
        }
    } else {
        header("Location: index.php?error=user_not_found");
        exit();
    }
}
?>
