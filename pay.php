<?php
require "Config.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

$email = "";
$card  = ""; // اسم input في الفورم
$plan  = "";
$date = date("Y-m-d H:i:s");
if(isset($_POST["email"]))
$email=$_POST["email"];

if(isset($_POST["card"]))
    $card=$_POST["card"];


if(isset($_POST["plan"]))
    $plan = $_POST["plan"]; 



    // 1️⃣ جلب user_id حسب email
  
    $result_user = $conn->query("SELECT User_id FROM users WHERE Email = '$email'");

    if ($result_user->num_rows > 0) {
        $user = $result_user->fetch_assoc();
        $user_id = $user['User_id'];

        // 2️⃣ التحقق من أن الكارد يخص هذا المستخدم
       
        $result_card = $conn->query("SELECT Cards_id FROM cards WHERE Cards_id = '$card' AND User_id = '$user_id'");

        if ($result_card->num_rows > 0) {
            $card_data = $result_card->fetch_assoc();
            $card_id = $card_data['Cards_id'];

            // 3️⃣ إدخال الدفع في جدول payments
            
            if ($conn->query("INSERT INTO payments (User_id, Card_id, Plans_id,Pay_Date) 
                VALUES ('$user_id', '$card_id', '$plan','$date')") === TRUE) {
                    
                header("Location: Home.php");
                exit;
            } else {
                echo "Error: " . $conn->error;
            }

        } else {
            echo "<p style='color:red;'>This card does not belong to the provided email.</p>";
        }

    } else {
        echo "<p style='color:red;'>Email not found.</p>";
    }
} 



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    
   <link rel="stylesheet" href="CSS/pay.css">
   


</head>
<body >

 <div id="pay" class="col-12 col-md-6 col-lg-4">
     <img src="Titan_Gym_Strength_Logo.png" alt="logo">
        <h1>Payment </h1>

        <form method="POST">
           
            <input type="email" placeholder="Email" name="email" id="email" class="alert alert-warning " required><br>
            <input type="text" placeholder="GymCard Number" name="card" id="pass" class="alert alert-warning" required><br>
           <select name="plan" id="select" aria-placeholder="Select Plan" class="alert alert-warning" >
            <option value="1">Bronze</option>
            <option value="2">Silver</option>
            <option value="3">Gold</option>
           </select>
            
           <div id="check" >
           <input type="checkbox" value="agree"  style="float: left; margin-bottom: 14%; "required ><label style="color:#d4af37">The Client agrees to pay the required membership fee for the selected plan (Bronze, Silver, or Gold).
All payments must be completed in full at the time of registration unless an installment option is officially provided by the Gym.</label><br></div>
            <input type="submit" value="Pay" class="alert alert-warning">
            
        </form>
       
 </div>

</body>
</html>