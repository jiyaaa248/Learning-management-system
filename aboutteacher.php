<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About - LMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body, html {
      height: 100%;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }
    /* Background Video */
    .video-bg {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    /* Overlay to make content readable */
    .overlay {
      background-color: rgba(0, 0, 0, 0.6);
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
    }

    nav {
      background-color: rgba(44, 62, 80, 0.85);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      z-index: 2;
    }

    .logo-container {
      order: -1;
    }

    .logo {
      height: 80px;
    }

    .nav-links ul {
      list-style-type: none;
      display: flex;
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

    .content {
      position: relative;
      z-index: 2;
      color: #ecf0f1;
      padding: 100px 50px 50px;
      max-width: 800px;
      margin: auto;
      background-color: rgba(0, 0, 0, 0.4);
      border-radius: 15px;
      animation: fadeIn 1.5s ease-in-out;
    }

    h1 {
      font-size: 36px;
      margin-bottom: 20px;
      color: #ffffff;
    }

    p {
      font-size: 18px;
      line-height: 1.8;
      color: #ecf0f1;
      margin-bottom: 20px;
    }

    @keyframes fadeIn {
      0% {opacity: 0; transform: translateY(20px);}
      100% {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 768px) {
      .content {
        padding: 60px 20px;
      }
      h1 {
        font-size: 28px;
      }
      p {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>

  <!-- Background Video -->
  <video autoplay muted loop class="video-bg">
    <source src="lmsvideoo.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
  </video>
  <div class="overlay"></div>

  <!-- Navigation Bar -->
  <nav>
    <div class="logo-container">
      <img src="s.png" alt="SJA LMS Logo" class="logo">
    </div>
    <div class="nav-links">
      <ul>
        <li><a href="lms.html">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#">Courses</a></li>
        <li><a href="studentdashboard.php">dashboard</a></li>
        <li><a href="contact.php">Contact</a></li>
         <li><a href="logout.php">logout</a></li>
      </ul>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="content" id="about">
    <h1>About Our Learning Management System</h1>
    <p>
      This project presents the development of a Learning Management System (LMS) designed to streamline and digitize educational processes for any academic institution or group-based learning environment.
      The system incorporates features to manage courses, share content, mark attendance, handle assignments, facilitate communication, and more.
    </p>
    <p>
      With multiple user roles including Admin, Teacher, and Student, the LMS provides secure authentication and role-specific functionalities.
      It is designed to be scalable, adaptable, and suitable for any educational setting that seeks digital transformation.
    </p>
    <p>
      The goal is to replace traditional manual systems with a centralized, efficient, and user-friendly platform that enhances learning outcomes and simplifies administrative tasks.
    </p>
  </div>
</body>
</html>