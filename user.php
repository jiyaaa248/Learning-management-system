<?php include 'database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Management Dashboard | LMS</title>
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
      font-size: 14px;
      cursor: pointer;
    }
    .update-btn {
      background-color: #28a745;
      margin-right: 5px;
    }
    .delete-btn {
      background-color: #dc3545;
    }
  </style>
</head>
<body>

<h2>User Management Dashboard</h2>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>First Name</th>
      <th>Last Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
      $result = mysqli_query($connection, "SELECT * FROM user");
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['first_name']}</td>
            <td>{$row['last_name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['role']}</td>
            <td>
              <a href='userupdate.php?id={$row['id']}' class='action-btn update-btn'>Update</a>
              <a href='userdelete.php?id={$row['id']}' class='action-btn delete-btn' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>
            </td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='6' style='text-align:center;'>No users found.</td></tr>";
      }
    ?>
  </tbody>
</table>

</body>
</html>
