<?php
session_start();

$flag=0;
if($_SERVER['REQUEST_METHOD'] == "POST"){
    
    require"Config.php";
$email = "";
$password = "";
if(isset($_POST["email"])){
    $email = $_POST["email"];
    
}
if(isset($_POST["pass"])){
    $password = $_POST["pass"];
}

$result=$conn ->query("select * from users where Email='$email' and Password='$password'");
if($result->num_rows > 0){
    $user = $result->fetch_assoc();

$_SESSION['fullname'] = $user['Full_Name'];
$_SESSION['email']    = $user['Email'];
$_SESSION['phone']    = $user['Phone'];
$_SESSION['plan_id']  = $user['pid'];


$_SESSION['User_id'] = $user['User_id'];
$_SESSION['Role'] = $user['Role'];
if($_SESSION['User_id'] == $user['User_id'] && $_SESSION['Role'] == $user['Role']){


header("Location: index.php");
exit;
}

}else{
    $flag=1;

 echo "<script>alert('Email or password is incorrect');</script>";
}

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="CSS/Login.css">


</head>
<body >

 <div id="login" class="col-12 col-md-6 col-lg-4" >
     <img src="Titan_Gym_Strength_Logo.png" alt="logo">
        <h1>Login</h1>

        <form action="" method="POST" onsubmit="return checkEmail()" >
            <input type="email" placeholder="Email" name="email" id="email" class="alert alert-warning " required><br>
            <input type="password" placeholder="Password" name="pass" id="pass" class="alert alert-warning" required><br>
            <input type="submit" value="Log In" class="alert alert-warning" >
        </form>
        <p>New?<a href="signup.php">Sign up!</a></p>
 </div>


<script>
    function helperCheckemail(){
    var x =document.getElementById("email").value;
    var arr= x.split("@");
    if(arr.length==2&&arr[0].length>0&&arr[1].length>0){
      return true;
    }else return false;
  }
  function checkEmail(){
    if(helperCheckemail()){
    var x =document.getElementById("email").value;
    var arr = x.split(".");
    if(arr.length==2&&arr[0].length>0&&arr[1].length>0){
      return true;
    }else alert("invalid email format example: example@example.example");
  }else alert("Invalid email format example: example@example.example");
  }
</script>
</body>
</html> 