<?php
// Database connection
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'lms';
$connection = mysqli_connect($host, $username, $password, $dbname);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = mysqli_query($connection, "INSERT INTO contact (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')");

    if ($sql) {
        echo "<script>alert('Successfully Submitted')</script>";
    } else {
        echo "<script>alert('Error submitting form')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact Us | LMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    * {
        margin: 0;
        padding: 0;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        box-sizing: border-box;
    }

    #bg-video {
        position: absolute;
        right: 0;
        bottom: 0;
        min-width: 100%;
        min-height: 100%;
        object-fit: cover;
        z-index: -1;
        opacity: 0.7;
    }

    .contact {
        position: relative;
        min-height: 100vh;
        padding: 50px 100px;
        display: flex;
        justify-content: center;
        flex-direction: column;
        background: none;
        z-index: 1;
    }

    .contact .content {
        max-width: 800px;
        text-align: center;
    }

    .contact .content h2 {
        font-size: 40px;
        font-style: italic;
        font-weight: 500;
        color:white;
        text-align: center;
        margin-left: 200px;
    }

    .contact .content p {
        font-size: 18px;
        color: white;
        text-align: center;
        font-style: italic ;
        margin-left: 150px;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        margin-top: 30px;
    }

    .contact-info {
        display: flex;
        justify-content: space-between;
        width: 50%;
        flex-direction: column;
    }

    .contact .contact-info .box {
        position: relative;
        padding: 20px;
        display: flex;
    }

    .contact .contact-info .box .icon {
        min-width: 60px;
        height: 60px;
        background: #8e1c1c;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-size: 22px;
    }

    .contact .contact-info .box .text {
        display: flex;
        margin-left: 20px;
        font-size: 16px;
        color:wheat;
        flex-direction: column;
    }

    .contact .contact-info .box .text h3 {
        font-weight: bold;
    }

    .forms {
        width: 100%;
        max-width: 300px;
        padding: 20px;
        background-color:wheat;
        margin: 0 auto;
    }

    .forms h3 {
        font-size: 20px;
        color:#650862;
        text-align: center;
    }

    .inputbox {
        position: relative;
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .forms input, .forms textarea {
        width: 100%;
        padding: 5px 0;
        margin: 10px 0;
        font-size: 16px;
        border: none;
        border-bottom: 1px solid #650862;
        outline: none;
        background: transparent;
    }

    .forms textarea {
        resize: none;
        height: 80px;
    }

    button {
        background-color:#650862;
        color: white;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }

    button:hover {
        background-color: rgb(182, 58, 118);
    }

    @media (max-width: 768px) {
        .container {
            flex-direction: column;
        }
        .contact-info {
            width: 100%;
            margin-bottom: 30px;
        }
        .forms {
            max-width: 100%;
        }
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

  
  <video autoplay muted loop id="bg-video">
    <source src="contactvideo.mp4" type="video/mp4">
   
  </video>

  <section class="contact">
    <div class="content">
      <h2>Contact Us</h2>
      <p>We would love to hear from you! If you have any questions, suggestions, or just want to say hello, feel free to contact us. We’re happy to hear your thoughts!</p>
    </div>
    <div class="container">
      <div class="contact-info">
        <div class="box">
          <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
          <div class="text">
            <h3>Address</h3>
            <p>Biratnagar, Nepal</p>
          </div>
        </div>
        <div class="box">
          <div class="icon"><i class="fas fa-phone"></i></div>
          <div class="text">
            <h3>Phone</h3>
            <p>9812376478</p>
          </div>
        </div>
        <div class="box">
          <div class="icon"><i class="fas fa-envelope"></i></div>
          <div class="text">
            <h3>Email</h3>
            <p>info@sja.com</p>
          </div>
        </div>
      </div>
      <div class="forms">
        <h3>Send us a Message</h3>
        <form method="post">
          <div class="inputbox">
            <input type="text" name="name" placeholder="Enter your name" required />
          </div>
          <div class="inputbox">
            <input type="email" name="email" placeholder="Enter your email" value="sja@gmail.com" required />
          </div>
          <div class="inputbox">
            <input type="text" name="subject" placeholder="Enter subject" required />
          </div>
          <div class="inputbox">
            <textarea name="message" placeholder="Enter your message" required></textarea>
          </div>
          <button type="submit" name="submit">Submit</button>
        </form>
      </div>
    </div>
  </section>
</body>
</html>