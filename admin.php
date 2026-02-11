<?php
require "config.php";
$flag = 0;
$idUSer = "";
session_start();
if(!isset($_SESSION['User_id'])){
  
  header("Location: login.php");
}
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
   if (isset($_POST["id"])){
       $idUSer=$_POST["id"];
   }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = "";
    $password = "";
    $email = "";
    $phone = "";
    $planname="";
    $duration = "";
    $price = "";
    $features="";
    if (isset($_POST["Full_Name"])) {
        $username = $_POST["Full_Name"];
    }
    if (isset($_POST["Password"])) {
        $password = $_POST["Password"];
    }
    if(isset($_POST["Email"])){
        $email = $_POST["Email"];
    }
    if(isset($_POST["Phone"])){
        $phone = $_POST["Phone"];
    }
    if(isset($_POST["Gender"])){
        $gender = $_POST["Gender"];
    }
    if (isset($_POST["Plan_Name"])) {
        $planname = $_POST["Plan_Name"];
    }
    if (isset($_POST["Duration"])) {
        $duration = $_POST["Duration"];
    }
    if (isset($_POST["Price"])) {
        $price = $_POST["Price"];
    }
    if (isset($_POST["Features"])) {
        $features = $_POST["Features"];
    }

    if(isset($_POST["addUser"])) {
        $result = $conn->query("INSERT INTO users(Full_Name, Password, Email,Phone,Gender) VALUES ('$username', '$password', '$email','$phone','$gender')");
        if ($result == TRUE) {
            $flag = 1;
        } else {
            $flag = -1;
        }
    }else if(isset($_POST["updateUser"])) {
        $id = $_POST["id"];
        $result = $conn->query("update users set Full_Name = '$username', Password = '$password', Email = '$email',Phone='$phone',Gender='$gender' where User_id = '$id'");
      if ($result == TRUE) {
        $flag = 2;
        header("Location: admin.php"); 
        exit();
    } else {
        $flag = -2;
        echo "Error updating record: " . $conn->error;
    }
}
    else if(isset($_POST["updatePlan"])) {
        $planid = $_POST["Plans_id"];
        $result = $conn->query("update plans set Plan_name = '$planname', Duration = '$duration', Price = '$price',Features='$features' where Plans_id = '$planid'");
      if ($result == TRUE) {
        $flag = 4;
        header("Location: admin.php"); 
        exit();
    } else {
        $flag = -4;
        echo "Error updating record: " . $conn->error;
    }

      
    } else if(isset($_POST["deleteUser"])) {
        $id = $_POST["id"];
        $result = $conn->query("delete from users where User_id = '$id'");
        if ($result == TRUE) {
            $flag = 3;
        } else {
            $flag = -3;
        }
    }
}
$totalUsers = 0;
$result = $conn->query("SELECT COUNT(*) AS total_users FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    $totalUsers = $row['total_users'];
}
$loggedIn = isset($_SESSION['User_id']);
$role = "";
if(isset($_SESSION['Role'])){
    $role = $_SESSION['Role']; 
}



$idc = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST["Userid"])) {
        $idc = $_POST["Userid"];
    }
}

$card_id = ""; 

if (!empty($idc)) {
    $cardQuery = $conn->query("SELECT Cards_id FROM cards WHERE User_id='$idc'");

    if ($cardQuery && $cardQuery->num_rows > 0) {
        $row = $cardQuery->fetch_assoc();
        $card_id = $row['Cards_id']; 
    } else {
        $card_id = "No Card Found";    }
}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titan Admin</title>
   <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    html {
        scroll-behavior: smooth;
    }

    h1, h2, h3 {
        font-family: 'Oswald', sans-serif;
    }

    body, p, a, li, button {
        font-family: 'Montserrat', sans-serif;
    }

    html, body {
        height: 100%;
    }

    body{
      background-color: #0e0e0e;
      margin:0;
      padding:0;
      color: #f5e6b3;
    }

    #navbar{
        display: flex;
        align-items: center;
        justify-content:left;
        background-color: #1a1a1a;
        padding: 0.5% ;
        box-shadow: #d4af37 0px 0px 12px 3px;
        gap: 20px;
        width: 100%;
    }

    #navbar a{
        color: #d4af37;
        
        font-weight: bold;
        margin-left: 1%;
    }

    #logo{
        width: 100px;
    }

    h1{
        text-align: center;
        margin-top: 2%;
        text-shadow: #d4af37 0px 0px 10px;
    }

    #adminP{
        background-color: #151515;
        border: 1px solid #b89432;
        border-radius: 10px;
        box-shadow: #d4af37 0px 0px 10px 3px;
        margin: auto;
        margin-top: 3%;
        padding: 1%;
        width: 80%;
        color: #fefefe;
    }

  




    .status-box{
        background-color: #1a1a1a;
        border: 1px solid #b89432;
        border-radius: 15px;
        box-shadow: #d4af37 0px 0px 3px 2px;
        padding: 1.5%;
        margin:  1% 0;
        text-align: left;
    }
     
    #table-box{
        margin-top: 2%;
        background-color: #1a1a1a;
        border: 1px solid #b89432;
        border-radius: 15px;
        box-shadow: #d4af37 0px 0px 3px 2px;
        padding: 1.5%;

    }
    #table-plan{
        margin-top: 2%;
        margin-bottom: 2%;
        background-color: #1a1a1a;
        border: 1px solid #b89432;
        border-radius: 15px;
        box-shadow: #d4af37 0px 0px 3px 2px;
        padding: 1.5%;

    }
    

    hr{
        border-color: #b89432;
    }

    ul{
        padding-left: 1%;
        
    }
    
    button.btn{
        background-color: #b89432;
        border-color: #b89432;
        font-weight: 600;
        margin-right: 0.5%;
        margin-bottom: 0.5%;
        transition: all 0.3s ease-in-out;
    }


    button.btn:hover{
        background-color: #d4af37;
        border-color: #d4af37;
        box-shadow: #d4af37 0 0 10px;
        transform: scale(1.03);
    }

    
    #logout {
    position: absolute;
    right: 1%;
    top: 10%;
}


@media (max-width: 991px) { 
    #logout {
        position: static !important;
        margin-top: 20px;
        display: block;
    }
}
    
</style>
</head>
<body>
      <nav class="navbar navbar-expand-lg "  id="navbar" >
  <div class="container-fluid">
    <img src="Titan_Gym_Strength_Logo.png" alt="" id="logo">
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup" >
      <div class="navbar-nav"  style="gap: 20px;" >
         <a href="Home.php">Home</a>
        <?php
   
    if($loggedIn){
        echo '<a href="member.php">Member</a>';
        if(isset($_SESSION['Role']) && $_SESSION['Role'] == "Admin"){
    echo '<a href="admin.php">Admin Panel</a>';
      }

        echo '<a href="logout.php"   id="logout" ; " ><img src="logout.png"  style="width: 100px; "></a>';
    } 
    ?>
      </div>
    </div>
  </div>
</nav>

    
    </div>


        
<div id="adminP">    
        <div id="admin-head">

            <div >
               <h2>Statistics</h2>
               
               <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4  col-md-3 col-sm-12  status-box">
                        <h3>Total Users:  <?php echo $totalUsers-1; ?></h3>
                        
                    
                </div>
               </div>
    
     
            </div>
     <hr>
         

            <h2>User management</h2>
           
             <form id="form" action="admin.php" method="post" >
                <div class="form-group">
                    <label >Username</label>
                    <input type="text" class="form-control" placeholder="Username" name="Full_Name" id="Full_Name"  required>
                </div>
                <div class="form-group">
                    <label >Password</label>
                    <input type="password" class="form-control" placeholder="Password" name="Password" id="Password" required>
                </div>
                <div class="form-group">
                    <label >Email address</label>
                    <input type="email" class="form-control" name="Email" placeholder="Email address" id="Email" required>
                </div>
                <div class="form-group">
                    <label >Phone Number</label>
                    <input type="tel" class="form-control" name="Phone" placeholder="Phone Number" id="Phone" required>
                </div>
                <div class="form-group">
                    <label >Gender</label>
                    <input type="text" class="form-control" name="Gender" placeholder="Gender" id="Gender" required>
                </div>
                <div class="form-group">
                    <input type="submit" name="addUser" class="btn btn-dark " style=" background-color: #b89432;border-color: #b89432;font-weight: 600;margin-right: 0.5%;margin-top: 0.5%;transition: all 0.3s ease-in-out;" value="Add User">
                    <input type="submit" name="updateUser" class="btn btn-dark butto"class="btn btn-dark " style=" background-color: #b89432;border-color: #b89432;font-weight: 600;margin-right: 0.5%;margin-top: 0.5%;transition: all 0.3s ease-in-out;" value="Update User">
                    <input type="submit" name="deleteUser" class="btn btn-dark butto" class="btn btn-dark " style=" background-color: #b89432;border-color: #b89432;font-weight: 600;margin-right: 0.5%;margin-top: 0.5%;transition: all 0.3s ease-in-out;" value="delete user">
                </div>
                

                <input type="hidden" name = "id" id="User_id" >
                

            </form>
            
            <div class="row ">
        <div id="table-box" class="table-responsive">
            <table class="table table-dark table-striped table-hover " >
                <tr >
                    <th>
                        User ID
                    </th>
                    <th>
                        Username
                    </th>
                    <th>
                        Password
                    </th>
                    <th>
                        Email Address
                    </th>
                    <th>
                        Phone Number
                    </th>
                    
                    <th>Gender

                    </th>
                </tr>
                <?php
                    $result = $conn->query("SELECT * FROM users");
                    if($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                ?>
                            <tr onclick="getData(this);">
                                <td>
                                   <?php echo $row['User_id']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Full_Name']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Password']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Email']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Phone']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Gender']; ?>
                                </td>
                               
                                
                            </tr>

                <?php
                        }
                    }
                ?>



            </table>
        </div>
    </div>
        <hr>
        
            <h2>Plans management</h2>
             <form id="form" action="admin.php" method="post" >
               
                <div class="form-group">
                    <label >Plan Name</label>
                    <input type="text" class="form-control" placeholder="Plan Name" name="Plan_Name" id="Plan_Name" required>
                </div>
                <div class="form-group">
                    <label >Duration</label>
                    <input type="text" class="form-control" name="Duration" placeholder="Duration" id="Duration" required>
                </div>
                <div class="form-group">
                    <label >Price</label>
                    <input type="text" class="form-control" name="Price" placeholder="Price" id="Price" required>
                </div>
                <div class="form-group">
                    <label >Features</label>
                    <input type="text" class="form-control" placeholder="Features" name="Features" id="Features"  required>
                </div>
                
                <div class="form-group">
                    <input type="submit" name="updatePlan" class="btn btn-dark butto"class="btn btn-dark " style=" margin-top: 0.5%; background-color: #b89432;border-color: #b89432;font-weight: 600;margin-right: 0.5%;margin-bottom: 0.5%;transition: all 0.3s ease-in-out;" value="Edit Plan">
                   
                </div>
                

                <input type="hidden" name="Plans_id" id="Plans_id">


            </form>
            
            
        
            <div  id="table-plan" class="table-responsive">
                <table class="table table-dark table-striped table-hover">
                    <h2>Available Plans</h2>
                    <thead>
                        <tr>
                            <th>PlanID</th>
                            <th>Plan Name</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>features</th>
                            
                        </tr>
                    </thead>
                    <?php
                    $result = $conn->query("SELECT * FROM plans");
                    if($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                ?>
                            <tr onclick="getDataPlan(this);">
                                <td>
                                   <?php echo $row['Plans_id']; ?>
                                </td>
                                
                                <td>
                                    <?php echo $row['Plan_Name']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Duration']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Price']; ?>
                                </td>
                                <td>
                                    <?php echo $row['Features']; ?>
                                </td>
                                
                            </tr>

                <?php
                        }
                    }
                ?>
                </table>
        
        
            

            </div>
            
</div>

</div>



<div>

              <div >
               
               <form id="form" action="admin.php" method="post" >
               
                <div class="form-group">
                    <label >UserId</label>
                    <input type="text" class="form-control" placeholder="UserId" name="Userid" id="Userid" style="width: 33%;" required >

            </form>
            
               <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4  col-md-3 col-sm-12  status-box">
                        <h3>Card ID:  <?php echo $card_id ?></h3>
                        
                    
                </div>
               </div>
    
     
            </div>
            
</div>



<script>
    <?php
        $str = "";
    $result = $conn->query("SELECT * FROM users");
    if($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $str .= $row['User_id'] . ",";
        }
    }

    ?>

    var str = "<?php echo $str; ?>";
    var contr = str.split(",");
    function getData(row){
    let cells = row.children;
console.log(cells[0].innerText);

    document.getElementById("User_id").value  = cells[0].innerText.trim();
    document.getElementById("Full_Name").value = cells[1].innerText.trim();
    document.getElementById("Password").value  = cells[2].innerText.trim();
    document.getElementById("Email").value     = cells[3].innerText.trim();
    document.getElementById("Phone").value     = cells[4].innerText.trim();
    document.getElementById("Gender").value    = cells[5].innerText.trim();
}
<?php
        $strp = "";
    $resultp = $conn->query("SELECT * FROM plans");
    if($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $str .= $row['Plans_id'] . ",";
        }
    }

    ?>

    var strp = "<?php echo $strp; ?>";
    var contrp = strp.split(",");

function getDataPlan(row){
    let cells = row.children;
console.log(cells[0].innerText);
    document.getElementById("Plans_id").value  = cells[0].innerText.trim();
    document.getElementById("Plan_Name").value  = cells[1].innerText.trim();
    document.getElementById("Duration").value = cells[2].innerText.trim();
    document.getElementById("Price").value  = cells[3].innerText.trim();
    document.getElementById("Features").value     = cells[4].innerText.trim();
   
}
</script>





</body>
</html>