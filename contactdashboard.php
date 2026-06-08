<?php
session_start();
include 'database.php'; // Fetch users
$result = $connection->query("SELECT * FROM user");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #f5f5f5;
        }

        a, button {
            padding: 5px 10px;
            text-decoration: none;
            font-weight: bold;
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
        }

        a:hover, button:hover {
            background-color: #34495e;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">User Management</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Email</th><th>Role</th><th>First Name</th><th>Last Name</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td><?= $user['role'] ?></td>
                    <td><?= $user['first_name'] ?></td>
                    <td><?= $user['last_name'] ?></td>
                    <td>
                        <a href="contactupdate.php?id=<?= $user['id'] ?>">Edit</a>
                        <a class="btn-delete" href="contactdelete.php?id=<?= $user['id'] ?>" onclick="return confirm('Delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</body>
</html>
