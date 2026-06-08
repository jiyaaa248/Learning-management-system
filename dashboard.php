<?php include 'database.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      background: linear-gradient(135deg, #f3f4f6, #e0e7ff);
    }

    .main-content {
      flex: 1;
    }

    .dashboard-title {
      font-weight: 600;
      color: #333;
    }

    .card-box {
      border-radius: 15px;
      transition: transform 0.2s ease, box-shadow 0.3s ease;
    }

    .card-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card h5 {
      font-size: 1.2rem;
    }

    .btn {
      border-radius: 25px;
    }

    .section-title {
      margin-top: 30px;
      margin-bottom: 15px;
      font-weight: 500;
      color: #444;
    }

    /* Navbar */
    nav {
      background-color: rgba(44, 62, 80, 0.95);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      height: 80px;
    }

    .nav-links ul {
      list-style-type: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    .nav-links ul li {
      margin: 0 15px;
    }

    .nav-links ul li a {
      text-decoration: none;
      color: #ecf0f1;
      font-weight: 600;
      font-size: 16px;
      transition: color 0.3s ease;
    }

    .nav-links ul li a:hover {
      color: #1abc9c;
    }

    /* Footer */
    footer {
      background-color: rgba(0, 0, 0, 0.8);
      color: white;
      text-align: center;
      padding: 20px 10px;
      font-size: 14px;
    }

    footer .footer-links {
      margin-bottom: 10px;
    }

    footer .footer-links a {
      color: #00eaff;
      text-decoration: none;
      margin: 0 10px;
      transition: color 0.3s;
    }

    footer .footer-links a:hover {
      color: #ffffff;
    }

    @media (max-width: 768px) {
      .nav-links ul {
        flex-direction: column;
        align-items: flex-end;
      }

      .nav-links ul li {
        margin: 10px 0;
      }

      footer {
        font-size: 12px;
        padding: 15px 5px;
      }

      footer .footer-links a {
        display: block;
        margin: 5px 0;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="logo-container">
      <img src="s.png" alt="SJA LMS Logo" class="logo">
    </div>
    <div class="nav-links">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="#">Courses</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="main-content">
    <div class="container mt-4">
      <h2 class="dashboard-title mb-4">📊 Admin Dashboard</h2>

      <?php
        // Total Users
        $userQuery = mysqli_query($connection, "SELECT COUNT(*) AS total_users FROM user");
        $userCount = mysqli_fetch_assoc($userQuery)['total_users'];

        // Total Contacts
        $contactQuery = mysqli_query($connection, "SELECT COUNT(*) AS total_contacts FROM contact");
        $contactCount = mysqli_fetch_assoc($contactQuery)['total_contacts'];
      ?>

      <!-- Overview Cards -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card text-white bg-primary p-3 card-box">
            <h5>👤 Total Users</h5>
            <p class="fs-4"><?= $userCount ?></p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card text-white bg-success p-3 card-box">
            <h5>📩 Total Contacts</h5>
            <p class="fs-4"><?= $contactCount ?></p>
          </div>
        </div>
      </div>

      <!-- Management Cards -->
      <h4 class="section-title">🛠️ Management</h4>
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card bg-light p-3 card-box">
            <h4>📨 Manage Contacts</h4>
            <a href="cdashboard.php" class="btn btn-primary mt-2">View Contacts</a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card bg-light p-3 card-box">
            <h4>👤 Manage Users</h4>
            <a href="user.php" class="btn btn-primary mt-2">View Users</a>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <h4 class="section-title">⚡ Quick Actions</h4>
      <div class="card p-3 card-box">
        <div class="d-flex gap-3 flex-wrap">
          <a href="adduser.php" class="btn btn-outline-primary">➕ Add User</a>
          <a href="addcourse.php" class="btn btn-outline-success">➕ Add Course</a>
          <a href="reports.php" class="btn btn-outline-dark">📈 View Reports</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-links">
      <a href="#">Privacy Policy</a> |
      <a href="#">Terms of Use</a> |
      <a href="contact.php">Contact Us</a>
    </div>
    <div>
      © 2025 SJA LMS. All rights reserved.
    </div>
  </footer>

</body>
</html>
