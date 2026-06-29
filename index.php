<?php

  error_reporting(0);
  session_start();
  session_destroy();

  if($_SESSION['message'])
  {
       $message=$_SESSION['message'];

       echo "<script type='text/javascript'>
       
       alert('$message');

       </script>";
  }

  $host="localhost";
  $user="root";
  $password="";
  $db="schoolproject";

  $data=mysqli_connect($host,$user,$password,$db);

  $sql="SELECT * FROM teacher";

  $result=mysqli_query($data,$sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
   <nav>
       <label class="logo">W-School</label>

       <ul>
          <li><a href="">Home</a></li>
          <li><a href="">Contact</a></li>
          <li><a href="">Admission</a></li>
          <li><a href="login.php" class="btn btn-success">Login</a></li>
       </ul>
   </nav>

   <div class="section1">
       
       <label class="img_text">We Teach Students With Care</label>
       <img class="main_img" src="school.png">  

   </div>

   <center>
       <h1>Our Teachers</h1>
   </center>

   <div class="container">
       
       <div class="row">

     
            
          <div class="col-md-4">
               
            <img class="welcome_img" src="playground.jpg">
             
          </div>

    

          <div class="col-md-8">

            <h1>Welcome to W-School</h1>

             <p>Green Valley Public School is dedicated to providing quality education in a safe and supportive environment. The school encourages students to develop academic excellence, creativity, and strong moral values. Experienced teachers use modern teaching methods to make learning engaging and effective. In addition to academics, students participate in sports, cultural activities, science exhibitions, and community service programs to build confidence and teamwork. The school has well-equipped classrooms, a library, computer labs, and playgrounds that support overall development. By fostering discipline, curiosity, and leadership skills, Green Valley Public School prepares students to become responsible citizens and lifelong learners.</p>
                    
          </div>

        

       </div>
   </div>

   <center>
        <h1>Our Teachers</h1>
   </center>

   <div class="container">
      
        <div class="row">

                <?php
       
                while($info=$result->fetch_assoc())
                 { 
       
                ?>
             
            <div class="col-md-4">

            <img class="teacher" src="<?php echo "{$info['image']}" ?>">
  
             <h3><?php echo "{$info['name']}" ?></h3>
                 
             <h5><?php "{$info['description']}" ?></h5>
            </div>
             <?php 
          
                }
          
              ?>


        </div>

   </div>


   <!-- Courses -->

    <center>
        <h1>Our Courses</h1>
   </center>

   <div class="container">
      
        <div class="row">
             
            <div class="col-md-4">

            <img class="teacher" src="web_development.png">

            <h3>Web Developer</h3>
                   
            </div>

            <div class="col-md-4">

            <img class="teacher" src="graphic_design.png">

           <h3>Graphic Designing</h3>
                   
            </div>

            <div class="col-md-4">

            <img class="teacher" src="digital_marketing.png">

            <h3>Marketing</h3>
                   
            </div>

        </div>

   </div>

   <center>
       <h1 class="adm">Admission Form</h1>
   </center>

    <div align="center" class="admission_form">

        <form action="data_check.php" method="POST">
            
             <div class="adm_int">
                 <label class="label_text">Name</label>
                 <input class="input_deg" type="text" name="name">
             </div>

             <div class="adm_int">
                 <label class="label_text">Email</label>
                 <input class="input_deg" type="email" name="email">
             </div>

             <div class="adm_int">
                 <label class="label_text">Phone</label>
                 <input class="input_deg" type="text" name="phone">
             </div>

             <div class="adm_int">
                 <label class="label_text">Message</label>
                 <textarea class="input_txt" name="message"></textarea>
             </div>

             <div class="adm_int">
                 <input class="btn btn-primary" id="submit" type="submit" value="apply" name="apply">
             </div>

        </form>
        
    </div>

    <footer>
        <h4 class="footer_text">All @copyright reserved by Alex Tech Knowledge</h4>
    </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>