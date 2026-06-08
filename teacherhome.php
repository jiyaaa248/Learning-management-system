<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>LMS Home Page</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('aboutlms.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      flex-direction: column;
    }

    .container {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    /* Navbar */
    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background-color:rgba(10, 198, 215, 0.2);
      box-shadow: 0 2px 8px rgba(78, 27, 166, 0.1);
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .logo-container img {
      height: 80px;
    }

    .nav-links ul {
     list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
    }

    .nav-links ul li {
      margin-left: 30px;
    }

    .nav-links ul li a {
      text-decoration: none;
      color:white;
      font-weight: 600;
      font-size: 16px;
      transition: color 0.3s;
    }

    .nav-links ul li a:hover {
      color: #00eaff;
    }

    /* Hero Section */
    .hero {
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 60px 40px;
      background-color: rgba(43, 39, 39, 0.95);
      margin: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      flex-wrap: wrap;
    }

    .hero-text {
      max-width: 500px;
      text-align: left;
    }

    .hero-text h1 {
      font-size: 2.5rem;
      color: white;
      margin-bottom: 20px;
      font-style: italic;
    }

    .hero-text p {
      font-size: 1.2rem;
      color:white;
      font-style: italic;
    }

    .circle-img {
      width: 250px;
      height: 250px;
      border-radius: 50%;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(124, 4, 4, 0.2);
      margin-top: 20px;
    }

    .circle-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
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

    /* Responsive */
    @media (max-width: 768px) {
      .hero {
        flex-direction: column;
        text-align: center;
      }

      .hero-text {
        max-width: 100%;
      }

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

  <div class="container">

    <nav>
      <div class="logo-container">
        <img src="s.png" alt="SJA LMS Logo">
      </div>
      <div class="nav-links">
        <ul>
          <li><a href="#">Home</a></li>
          <li><a href="aboutteacher.php">About</a></li>
          <li><a href="courseteacher.php">course</a></li>
   
    <li><a href="contact.php">Contact</a></li>
           <li><a href="teacherdashboard.php">dashboard</a></li>
          <li><a href="logout.php">logout</a></li>
        </ul>
      </div>
    </nav>

    <section class="hero">
      <div class="hero-text">
        <h1>Welcome to the LMS</h1>
        <p>An effective learning management system for teachers and students</p>
      </div>
      <div class="circle-img">
        <img src="aboutlms.jpg" alt="LMS">
      </div>
    </section>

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
