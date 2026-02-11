<?php
session_start();
require "config.php";
$loggedIn = isset($_SESSION['User_id']);
$role = "";
if(isset($_SESSION['Role'])){
    $role = $_SESSION['Role']; 
}

$joinLink = "login.php"; 
if ($loggedIn) {
    $joinLink = "pay.php"; 
}



$plans = [];

$values = $conn->query("SELECT * FROM plans");
while ($row = $values->fetch_assoc()) {
    $plans[] = $row;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titan Gym</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="css/Home.css">

    <style>
         #logout {
    position: absolute;
    right: 1%;
    top: 10%;
}


@media (max-width: 991px) { 
    #logout {
        position: static ;
        margin-top: 20px;
        display: block;
    }
}
    #login {
    position: absolute;
    right: 1%;
    top: 10%;
}

 
@media (max-width: 991px) { 
    #login {
        position: static ;
        margin-top: 20px;
        display: block;
    }
}
    </style>

</head>
<body>
     <!-- nav bar -->
         <nav class="navbar navbar-expand-lg "  id="nav" >
  <div class="container-fluid">
    <img src="Titan_Gym_Strength_Logo.png" alt="" id="logo">
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup" >
      <div class="navbar-nav"  style="gap: 20px;" >
         <a href="index.php">Home</a>
    <a href="#Trainers">Trainers</a>
    <a href="#Plans" >Plans</a>
        <?php
    if($loggedIn){
        echo '<a href="member.php">Member</a>';
        if(isset($_SESSION['Role']) && $_SESSION['Role'] == "Admin"){
    echo '<a href="admin.php">Admin Panel</a>';
      }

        echo '<a href="logout.php" id="logout" ><img src="logout.png"  style="width: 100px;"></a>';
    } else {
        echo '<a href="login.php" id="login" ><img src="login.png"  style="width: 80px;"></a>';
    }
    ?>
      </div>
    </div>
  </div>
</nav>

    <br>


    <!-- discrebtion for the gym-->
    <div id="Welcome" style="text-align: center;">
        <h1>Welcome to TITAN GYM</h1>
    <p>Integrated management of the club, coaches, and members</p>
    <p style="padding: 5%; line-height: 2.3;">Welcome to <b>TITAN GYM </b>, where fitness becomes a lifestyle — not just a goal. <br>
Our mission is to help you build strength, confidence, and a healthier version of yourself in a supportive and motivating environment.
We offer state-of-the-art equipment, a wide range of training programs, and professional trainers who are dedicated to guiding you every step of the way.

Whether you’re a beginner taking your first step into fitness or an athlete aiming to reach the next level, our gym is designed to meet your needs. We believe in progress, not perfection — and we’re here to make every workout count.
<br>Join our community, challenge your limits, and start transforming your life today. At TITAN GYM, your goals are our passion.</p>



      <!--Cards for the gym picturs-->
    </div>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-3">
                <img src="pic1.png" alt="pic1" class="pic">

            </div>
            <div class="col-lg-4 col-md-4 col-sm-3">
                <img src="pic3.png" alt="pic3" class="pic">

            </div>
            <div class="col-lg-4 col-md-4 col-sm-3">
                <img src="pic2.png" alt="pic2" class="pic">

            </div>
        </div>

    </div>
    
    <!--cards why choose the gym-->
<div class="container-fluid" style="margin-top: 5%;">
   
    <h2 style="text-align:center; color:#e6cd70; ">Why Choose TITAN GYM?</h2>

    <div class="row">
        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <p>The latest high-quality fitness equipment from top global brands</p>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <p>Highly experienced and professional trainers</p>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <p>Monthly member progress tracking + safe training environment</p>
        </div>
    </div>
</div>



<!--cards for the gym coaches-->
<div class="container-fluid" style="margin-top: 10%;" id="Trainers">
    <h2 style="text-align:center; color:#e6cd70; ">Our Trainers</h2>

    <div class="row">

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <img src="cbum2.png" class="img-fluid  pfp" alt="" >
            <p style="margin-top: 10%;">Ahmed <br> -Strength Coach-<br>Experience: 9 Years</p>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-12  x"  >
            <img src="goat.png" class="img-fluid pfp" alt="">
            <p  style="margin-top: 10%;">Abo Roqaia <br> -CrossFit Trainer-<br>Experience: 7 Years</p>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <img src="david.png" class="img-fluid  pfp" alt="">
            <p style="margin-top: 10%;">Omar<br>-Fitness Instructor-<br>Experience: 8 Years</p>
        </div>

    </div>
    
</div>




<!--cards for titan gym plans-->
<div class="container-fluid" id="Plans" style="margin-top: 10%;">
    <h2 style="text-align:center; color:#e6cd70; margin-top: 10%;">Our Plans</h2>

    <div class="row">

        <?php foreach ($plans as $plan): ?>

            <?php
                // اختيار الخلفية + الصورة حسب اسم الخطة
                $background = "";
                $icon = "";
                $titleColor = "";

                if ($plan['Plan_Name'] == "Bronze") {
                    $background = "card7.png";
                    $icon = "bronze.png";
                    $titleColor = "#724e16";
                } 
                elseif ($plan['Plan_Name'] == "Silver") {
                    $background = "card8.png";
                    $icon = "silver.png";
                    $titleColor = "#ffffff";
                } 
                elseif ($plan['Plan_Name'] == "Gold") {
                    $background = "card12.png";
                    $icon = "Titan_Gym_Strength_Logo.png";
                    $titleColor = "#e6cd70";
                }
            ?>

            <div class="col-lg-3 col-md-3 col-sm-12 x"
                 style="background-image: url('<?= $background ?>'); 
                        background-repeat: no-repeat;
                        background-size: cover;
                        background-position: center;">

                <div class="card-header">
                    <img src="<?= $icon ?>" class="sub" alt="plan">
                    <br>
                    <p style="color: <?= $titleColor ?>;"><b><?= $plan['Plan_Name'] ?></b></p>
                </div>

                <div class="card-body">
                    <div class="subp">
                        <p>
                            <?= $plan['Duration'] ?><br>
                            <?= nl2br($plan['Features']) ?><br>
                            <?= $plan['Price'] ?>$
                        </p>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="btn btn-dark" onclick="window.location.href='<?= $joinLink ?>'">
                        Join
                    </button>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>



    <!--cards for users comments-->


<div class="container-fluid" style="margin-top: 10%;">
    <h2 style="text-align:center; color:#e6cd70; ">What Our Members Say</h2>

    <div class="row">

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <p>"The best gym I’ve ever joined. Modern equipment and very respectful trainers!"</p>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <p>"A clean, classy environment with great prices. I highly recommend the Silver plan."</p>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-12  x" >
            <p>"The lighting and atmosphere give you insane energy! An absolutely amazing gym."</p>
        </div>

    </div>
</div>

</body>
<!--the footer-->
<footer id="footer">

    <div class="footer-container">

        
        <div class="footer-row">
            <h3>Contact Us</h3>
            <p>
                +970 59-000-0000 - WhatsApp 24/7 <br>
                @TitanGym <br>
            </p>
        </div>

        
        <div class="footer-row" style="text-align:center;">
            <h3>TITAN GYM</h3>
            <p>Your Strength, Your Power.</p>
        </div>

        
        <div class="footer-row" style="text-align:right;">
            <h3>Opening Hours</h3>
            <p>
                Sat – Tue: 6 AM – 11 PM <br>
                Tue: 8 AM – 10 PM - Friday: Closed
            </p>
        </div>

    </div>

    <div id="copy">
        &copy; 2025 TITAN GYM. All Rights Reserved.
    </div>



</footer>


    

</html>