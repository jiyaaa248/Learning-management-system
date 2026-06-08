<?php include 'database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Dashboard | LMS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      padding: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #007bff;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    .action-btn {
      padding: 6px 12px;
      border: none;
      text-decoration: none;
      border-radius: 3px;
      color: white;
    }
    .update-btn {
      background-color: #28a745;
    }
    .delete-btn {
      background-color: #dc3545;
    }
  </style>
</head>
<body>

<h2>Contact Messages Dashboard</h2>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Subject</th>
      <th>Message</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
      $result = mysqli_query($connection, "SELECT * FROM contact");
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['subject']}</td>
            <td>{$row['message']}</td>
            <td>
              <a href='cupdate.php?id={$row['id']}' class='action-btn update-btn' onclick=\"return confirm('Are you sure you want to update this message?');\">Update</a>
              <a href='cdelete.php?id={$row['id']}' class='action-btn delete-btn' onclick=\"return confirm('Are you sure you want to delete this message?');\">Delete</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='6' style='text-align:center;'>No messages found.</td></tr>";
      }
    ?>
  </tbody>
</table>

</body>
</html>
