<?php



$flag=0;
if($_SERVER['REQUEST_METHOD'] == "POST"){
    require"Config.php";
 $fullname="";
 $phone="";   
$email = "";
$pass = "";
$gander="";
if(isset($_POST["fname"])){
    $fullname=$_POST["fname"];
}
if(isset($_POST["phone"])){
    $phone=$_POST["phone"];
}
if(isset($_POST["email"])){
    $email = $_POST["email"];
    
}
if(isset($_POST["pass"])){
    $pass = $_POST["pass"];
}
if(isset($_POST["gender"])){
    $gander=$_POST["gender"];
}



$result=$conn ->query("select * from users where Email='$email'");
if($result->num_rows == 0){
   $conn -> query("INSERT INTO `gymsys`.`users` (`Full_Name`, `Phone`, `Email`, `Password`, `Gender`, `Role`) VALUES ('$fullname', '$phone', '$email', '$pass', '$gander', 'user');");
      // 2️⃣ جلب user_id الذي تم إنشاؤه
        $user_id = $conn->insert_id;

        // 3️⃣ توليد رقم بطاقة تلقائي (مثال: random 8 digits)
        $card_number = rand(10000000, 99999999);

        // 4️⃣ إدخال البطاقة في جدول cards
        $conn->query("INSERT INTO cards (User_id, Cards_id) VALUES ('$user_id', '$card_number')");
      
header("Location:login.php");
exit();
}else{
    $flag=1;


}

}






?>

















<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
   <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="CSS/signup.css">

</head>
<body >
   
 <div id="signup" class="col-12 col-md-6 col-lg-4" >
     <img src="Titan_Gym_Strength_Logo.png" alt="logo">
        <h1>Sign Up!</h1>

        <form method="POST" onsubmit="return validateForm()">
            <input type="text" placeholder="Full Name" name="fname" id="fname" class="alert alert-warning " required><br>
            <input type="tel" placeholder="Phone Number" name="phone" id="phone" class="alert alert-warning" required><br>
            <input type="email" placeholder="Email" name="email" id="email" class="alert alert-warning " required><br>
            <input type="password" placeholder="Password" name="pass" id="pass" class="alert alert-warning" required><br>
            <input type="password" placeholder="Confirm Password" name="cpass" id="cpass" class="alert alert-warning" required><br>
            <input type="radio" name="gender" value="m" ><label style="color: #ffffff;" >Male</label>
            <input type="radio" name="gender" value="f" ><label style="color: #ffffff;" >Female</label><br>
            
            <input type="submit" value="Sign up" class="alert alert-warning" >
 
            
        </form>
        <p>Ready?<a href="login.html">Login!</a></p>
 </div>
<script>
function validateForm(){
    var pass = document.getElementById("pass").value;
    var cpass = document.getElementById("cpass").value;
    if(pass != cpass){
        alert("Passwords do not match");
        return false; // يمنع الفورم من الإرسال
    }

    var email = document.getElementById("email").value;
    var arr1 = email.split("@");
    if(arr1.length != 2 || arr1[0].length==0 || arr1[1].length==0){
        alert("Invalid email format example: example@example.com");
        return false;
    }

    var arr2 = email.split(".");
    if(arr2.length != 2 || arr2[0].length==0 || arr2[1].length==0){
        alert("Invalid email format example: example@example.com");
        return false;
    }
    
    var phone = document.getElementById("phone").value;
    if(phone.length<10||phone.length>10){
        alert("Enter valid PhoneNumber");
        return false;
    }

    return true; // كل شيء صحيح → يسمح بالإرسال
}




</script>
</body>
</html>