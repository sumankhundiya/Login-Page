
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
 <form method="post" class="mx-auto p-4 border rounded " style="max-width: 500px;">
  <div class="form-group">
    <label >Username</label>
    <input type="text" class="form-control" name="name" id="name"  placeholder="Enter your name " autocomplete="off">
  </div>
  <div class="form-group">
    <label >email</label>
    <input type="email" class="form-control" name="email" id="email"  placeholder="Enter your email " autocomplete="off">
  </div>
  <div class="form-group">
    <label >password</label>
    <input type="password" class="form-control" name="password" id="password"  placeholder="Enter your password " autocomplete="off">
  </div>
  
  
  <button type="submit" name="submit" class="btn btn-primary ">Sign Up</button>
    <button type="submit" name="login" class="btn btn-primary ">Login</button>
</form>

</div>
</body>
</html>

<?php
include("pdo.php");

if (isset($_POST["submit"])) {
    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $password = $_POST["password"];

    $errors = [];

    // Basic validation
    if (empty($name)) {
        $errors[] = "Plz fill out name.";
    }
    if ( empty($email) ) {
        $errors[] = "Plz fill out email.";
    }
    if ( empty($password)) {
        $errors[] = "Plz fill out password";
    }


    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

        $stmt = $conn->prepare("SELECT * FROM data WHERE email = :email");
        $stmt->execute([':email' => $email]);

        if ($stmt->rowCount() > 0) {
            $errors[] = "Email already exists. Try another one.";
        }
   

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $insert = $conn->prepare("INSERT INTO data (`name`, `email`,`password`) VALUES ('$name', '$email', '$password')");
        $insert->execute();

        if ($insert) {
            echo "<p style='color:green; text-align:center;'>Registration successfully completed</p>";
            session_start();

             $val=$_POST["name"];
             $val2=$_POST["email"];
             $val3=$_POST["password"];
             $_SESSION["name"]=$val;
             $_SESSION["email"]=$val2;
             $_SESSION["password"]=$val3;
             echo '<p style="color:white;" class="text-center">Your enetered name is '.$_SESSION["name"].'</p>';
             echo '<p style="color:white;" class="text-center">Your enetered email is '. $_SESSION["email"].'</p>';
             echo '<p style="color:white;" class="text-center">Your enetered password is '.$_SESSION["password"].'</p>';
        } else {
            echo "<p style='color:red; text-align:center;'>Registration failed. Try again.</p>";
        }
    } else {
           foreach ($errors as $error) {
           echo "<p style='color:red; text-align:center;'>$error</p>";
           }

        }

      


}

if (isset($_POST["login"])) {
    header('Location: login.php');
    exit;
}
?>