<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body, html {
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #e6f0ff, #f7faff);
      color: #2c3e50;
      display: flex;
      flex-direction: column;
    }
    .container {
      display: flex;
      flex: 1;
      overflow: hidden;
    }
    header {
      background-color: #003366;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 18px;
    }
    .datetime {
      font-size: 16px;
      background-color: #ffffff33;
      padding: 6px 12px;
      border-radius: 8px;
    }
    .sidebar {
      width: 220px;
      background-color: #003366;
      color: white;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .sidebar .logo {
      font-size: 24px;
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
    }
    .sidebar nav a {
      color: white;
      text-decoration: none;
      padding: 12px;
      border-radius: 8px;
      transition: 0.2s;
      display: block;
    }
    .sidebar nav a:hover,
    .sidebar nav a.active {
      background-color: #0059b3;
    }
    .main-content {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }
    .main-content h2 {
      font-size: 24px;
      color: #003366;
      margin-bottom: 10px;
      border-bottom: 2px solid #ccc;
      padding-bottom: 6px;
    }
    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .card-container div {
      background-color: white;
      border: 1px solid #ddd;
      border-left: 5px solid #007acc;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }
    .card-container div:hover {
      transform: translateY(-3px);
    }
    .logout {
      margin-top: auto;
      color: white;
      background: #b30000;
      padding: 10px;
      text-align: center;
      border-radius: 8px;
    }
    .logout:hover {
      background: #990000;
    }
    footer {
      background-color: #003366;
      color: white;
      text-align: center;
      padding: 10px;
      font-size: 14px;
    }
    .main-content::-webkit-scrollbar {
      width: 8px;
    }
    .main-content::-webkit-scrollbar-thumb {
      background-color: #ccc;
      border-radius: 4px;
    }
    @media screen and (max-width: 768px) {
      .container {
        flex-direction: column;
      }
      .sidebar {
        flex-direction: row;
        overflow-x: auto;
        width: 100%;
        justify-content: space-around;
        padding: 10px;
      }
      .main-content {
        padding: 15px;
      }
      header {
        flex-direction: column;
        align-items: flex-start;
      }
      .datetime {
        margin-top: 5px;
      }
    }
  </style>
</head>
<body>
  <header>
    <div><strong>STUDENT DASHBOARD</strong></div>
    <div class="datetime" id="datetimeBox">Loading...</div>
  </header>
  <div class="container">
    <aside class="sidebar">
      <h2 class="logo"> SJA LMS</h2>
      <nav>
        <a href="assignment.php">📋 Assignments</a>
        <a href="noties.php">📢 Notices</a>
        <a href="#deadlines">📆 Deadlines</a>
        <a href="materials.php">📂 Materials</a>
      </nav>
    </aside>
    <main class="main-content">
      <?php
      $host = "localhost";
      $username = "root";
      $password = "";
      $database = "lms";
      $conn = new mysqli($host, $username, $password, $database);
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }
      ?>

      <section id="assignments">
        <h2>Assignments</h2>
        <ul class="card-container">
        <?php
        $result = $conn->query("SELECT * FROM os_assignments");
        while($row = $result->fetch_assoc()) {
        ?>
          <li>
              <strong><?php echo $row['id']; ?></strong><br>
              <?php echo $row['title']; ?><br>
              Due: <?php echo $row['uploaded_at']; ?>
          </li><hr>
        <?php } ?>
        </ul>
      </section>

      <section id="notices">
        <h2>Notices</h2>
        <ul class="card-container">
        <?php
        $result = $conn->query("SELECT * FROM notices");
        while($row = $result->fetch_assoc()) {
        ?>
          <li>
              <strong><?php echo $row['title']; ?></strong><br>
              <?php echo $row['content']; ?><br>
              Date: <?php echo $row['notice_date']; ?>
          </li><hr>
        <?php } ?>
        </ul>
      </section>

      <section id="deadlines">
        <h2>Deadlines</h2>
        <ul class="card-container">
        <?php
        $result = $conn->query("SELECT * FROM deadlines");
        while($row = $result->fetch_assoc()) {
        ?>
          <li>
              <strong>Task:</strong> <?php echo $row['task']; ?><br>
              <strong>Deadline:</strong> <?php echo $row['deadline']; ?>
          </li><hr>
        <?php } ?>
        </ul>
      </section>

      <section id="materials">
        <h2>Course Materials</h2>
        <ul class="card-container">
        <?php
        $result = $conn->query("SELECT * FROM materials");
        while($row = $result->fetch_assoc()) {
        ?>
          <li>
              <strong><?php echo $row['title']; ?></strong><br>
              <a href="<?php echo $row['file_link']; ?>" target="_blank">Download</a>
          </li><hr>
        <?php } ?>
        </ul>
      </section>
    </main>
  </div>
  <footer>
    &copy; 2025 S-J-A Learning Management System. All rights reserved.
  </footer>
  <script>
    function updateDateTime() {
      const now = new Date();
      const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
      const dateStr = now.toLocaleDateString(undefined, options);
      const timeStr = now.toLocaleTimeString();
      document.getElementById("datetimeBox").innerHTML = ${dateStr} | ${timeStr};
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();
  </script>
</body>
</html>