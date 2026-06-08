 <?php
   $servername = "localhost";
   $username = "root"; // Change this to your MySQL username
   $Password = ""; // Change this to your MySQL password if you have set one
   $dbname = "lms"; // Your database name
   // Create connection
   $conn = new mysqli($servername, $username, $Password, $dbname);
   // Check connection
   if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
   }
   echo "Connected successfully";
   ?>