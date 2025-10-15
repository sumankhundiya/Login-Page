<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" >
        <style>
body {
  background-image: url('img2.jpg');
  background-size: cover;
  background-position: center;
}
form{
    background-color:#032f5d;
    color:white;
    margin-top: 150px;
}
</style>
</head>
<body>
  <div class="container">
        <form method="post" class=" mx-auto p-4 border rounded" style="max-width: 500px;">
  <div class="form-group">
    <label >email</label>
    <input type="email" class="form-control" name="email" id="email"  placeholder="Enter your email " autocomplete="off">
  </div>
  <div class="form-group">
    <label >password</label>
    <input type="password" class="form-control" name="password" id="password"  placeholder="Enter your password " autocomplete="off">
     <a href="forget.php" class="btn btn-sm btn-outline-light my-3" >Forgot Password?</a>

  </div>
  
  
   <button type="submit" name="submit" class="btn btn-primary my-10 ">Sign Up</button>
   <button type="login" name="login" class="btn btn-primary ">Login</button>

</form>

</div>
</body>
</html>
<?php
include("pdo.php");
if(isset($_POST["login"])){
    $email=$_POST["email"];
    $password=$_POST["password"];
   
    $stmt = $conn->prepare("SELECT * FROM `data` WHERE email = :email AND password=:password");
    $stmt->execute([':email' => $email,':password'=>$password]);

    if($stmt->rowCount() > 0){
        
          session_start();

             $val2=$_POST["email"];
             $val3=$_POST["password"];
             $_SESSION["email"]=$val2;
             $_SESSION["password"]=$val3;
             echo "<br/>";
             echo '<p style="color:white;" class="text-center">Your  email is '. $_SESSION["email"].'</p>';
             echo '<p style="color:white;" class="text-center">Your  password is '.$_SESSION["password"].'</p>';
    }
    else
    {
       echo "<p style='color:red; text-align:center;'>Email or Password wrong .Try Again.<p>";
    }
}


if(isset($_POST["submit"])){
    header('location:sign.php');
}

?>

