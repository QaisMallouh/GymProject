
<?php
session_start();
require "Config.php";
if(!isset($_SESSION['User_id'])){
    header("Location: login.php");
    exit();
}
// جلب بيانات المستخدم من الجلسة
$user=$_SESSION['User_id'];
$fullname = $_SESSION['fullname'];
$email    = $_SESSION['email'];
$phone    = $_SESSION['phone'];
$PlanQuery = $conn->query("SELECT Plans_id FROM payments WHERE User_id = '$user'");
if ($PlanQuery && $PlanQuery->num_rows > 0) {
    $PlanRow = $PlanQuery->fetch_assoc();
    $Plan = $PlanRow['Plans_id'];
} else {
    $Plan = null;  // أو 0
}

//$_SESSION['plan_id'];
$dateQuery = $conn->query("SELECT Pay_Date FROM payments WHERE User_id = '$user'");

if ($dateQuery && $dateQuery->num_rows > 0) {
    $dateRow = $dateQuery->fetch_assoc();
    $date = $dateRow['Pay_Date'];
} else {
    $date = "No payment found";
}
 

$loggedIn = isset($_SESSION['User_id']);
$role = "";
if(isset($_SESSION['Role'])){
    $role = $_SESSION['Role']; // "admin" أو "user"
}

$joinLink = "login.php"; // افتراضي: لو مش مسجل
if ($loggedIn) {
    $joinLink = "pay.php"; // لو مسجل دخول
}








?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Panel</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/member.css">
    <style>
    #logout {
    position: absolute;
    right: 1%;
    top: 10%;
}

/* على الموبايل... يكون تحت القوائم */
@media (max-width: 991px) { /* نفس حجم Bootstrap collapse */
    #logout {
        position: static ;
        margin-top: 20px;
        display: block;
    }
}
    </style>

</head>

<body>
  <nav class="navbar navbar-expand-lg "  id="nav" >
  <div class="container-fluid">
    <img src="Titan_Gym_Strength_Logo.png" alt="" id="logo">
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup" >
      <div class="navbar-nav"  style="gap: 20px;" >
          <a href="Home.php">Home</a>
       
        <a href="pay.php">Payment</a>
        <?php
        if($loggedIn){
        echo '<a href="member.php">Member</a>';
        if(isset($_SESSION['Role']) && $_SESSION['Role'] == "Admin"){
    echo '<a href="Admin.php">Admin Panel</a>';
      }
      else  if(isset($_SESSION['Role']) && $_SESSION['Role'] == "Admin"){
        echo '<a href="member.php">Member</a>';
      }

        echo '<a href="logout.php"   id="logout" ><img src="logout.png"  style="width: 100px;"></a>';
    } 
    ?>
      </div>
    </div>
  </div>
</nav>



   

    <h1>Member Panel </h1>

    <div id="box" class="col-md-4 col-sm-12">

        <div id="top ">
            <div class="colBox">
                <h2>Personal Information</h2>
                <p>Name: <?php echo "$fullname"?></p>
                <p>Email: <?php echo "$email"?></p>
                <p>Phone: <?php echo "$phone"?></p>
                
            </div>
            <hr>

            <div class="colBox">
                <h2>Membership Status</h2>
                <p>Current Plan: <span class="tag" ><?php   
                if($Plan == "1"){
                    echo "Bronze";

                }elseif($Plan == "2"){
                    
                    echo "Silver";
                }elseif($Plan == "3"){
                    echo "Gold";
                }else{
                    echo "No Plan Active";
                }

                
                ?></span></p>
                <p><?php echo "Start Date : ". $date;
                
                ?></p>
                
            </div>
        </div>
 

        <hr>

        <div class="rows">
            <div class="card">
                <h3>Remember</h3>
                <ul>
                    <li>Future you will thank you for today’s effort.</li>
                    <li>Form first, weight second — stay safe and grow stronger.</li>
                    <li>Your only competition is the person you were yesterday.</li>
                </ul>
            </div>

        </div>

       

    </div>

</body>
</html>
