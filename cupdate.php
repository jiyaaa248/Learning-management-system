<?php
include 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($connection, "SELECT * FROM contact WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $query = "UPDATE contact SET name='$name', email='$email', subject='$subject', message='$message' WHERE id=$id";

    if (mysqli_query($connection, $query)) {
        header("Location: cdashboard.php");
        exit();
    } else {
        echo "Update failed: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Contact Message</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4f8;
      padding: 30px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    form {
      max-width: 600px;
      margin: 0 auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
      color: #333;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 10px 15px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    textarea {
      height: 120px;
      resize: vertical;
    }

    input[type="submit"] {
      background: #007bff;
      color: #fff;
      border: none;
      padding: 12px 25px;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>
  <h2>Update Contact Message</h2>
  <form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

    <label>Subject:</label>
    <input type="text" name="subject" value="<?php echo $row['subject']; ?>" required>

    <label>Message:</label>
    <textarea name="message" required><?php echo $row['message']; ?></textarea>

    <input type="submit" name="update" value="Update">
  </form>
</body>
</html>
