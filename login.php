<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <title>Sign Up Page</title>
   
</head>


<body>
    <header>
    <div class="inputContainer">
        <div class="box">
        <a href="index.php" class="home"><i class="fa-solid fa-house"
        style="color:#1793bf;"></i></a>
        <?php
    include('connection.php');
    $page= 'navBar';
    $query = "SELECT *FROM images Where page ='$page'";
    $result = mysqli_query($conn,$query);
    while($row = mysqli_fetch_assoc($result)){
   echo' <img src="'.$row['src'].'" alt="'.$row['name'].'" class="logo">';
}
    ?>
        <form action="" method="post">

<div class="input">
    <label for="email"></label>
    <input type="email" name="email" id="email" placeholder="Email" required>
</div>
<div class="input">
    <label for="password"></label>
<input type="password" name="password" id="password" required placeholder="Password">
</div>
<div class="remember">
    <input type="checkbox" name="remember" id="remember" required>
    <label for="remember">Remember Me</label>
</div>
<div class="submit input">
    
<input type="submit" name="submit" value="Login">

</div>
</form>

<div class="registerLink">
    <a href="CreateAccount.php">
        <button type="button">Create an Account</button>
    </a>
</div>

    </div>
  
        </form>
        
</div>

    </header>
   
  

</body>

</html>
<?php

include('connection.php');
session_start();
if(isset($_POST['submit'])){
$email = $_POST['email'] ??'';
$password = $_POST['password']??'';
$remember = $_POST['remember']??'';
$password =md5($password .$email);

$sql = "SELECT * from users where email= '$email' and password ='$password'";
$result = mysqli_query($conn,$sql);
$rowno = mysqli_num_rows($result);

if($rowno==0){

    echo '<div class="errorMsg"><small>Wrong email or password</small></div>';

}

else

{
    $user= mysqli_fetch_assoc($result);
    $cookie_email = "email";
    $_SESSION['email']=$user['email'];
    $_SESSION['role']=$user['role'];
    
    if(isset($_POST['remember'])){
        setcookie('email', $user['email'],time() + (100000000), '/');
    } 
    else{
        setcookie('email', $user['email'],time() + (100000), '/');
    }
   if($user['role']== 'admin'){
    echo '<div id="loginMsg"><script>alert("Login successful!");
    window.location.href = "Admin.php";</script></div>';}
    else{
        echo '<div id="loginMsg"><script>alert("Login successful!");
    window.location.href = "index.php";</script></div>';
       
    }
    exit();
}
}
?>
<script src="JS/message.js"></script>