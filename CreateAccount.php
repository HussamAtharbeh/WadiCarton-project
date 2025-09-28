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
                        style="color:#1793bf ;"></i></a>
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
                        <label for="username"></label>
                        <input type="text" name="username" id="username" placeholder="Username" required>
                    </div>
                    <div class="input">
                        <label for="email"></label>
                        <input type="email" name="email" id="email" placeholder="Email" required>
                    </div>
                    <div class="input">
                        <label for="password"></label>
                        <input type="password" name="password" id="password" placeholder="Password" required>
                    </div>
                    
                    <div class="submit input">
                        <input type="submit" name="submit" value="Sign up">
                    </div>
                </form>
                <div class="HaveAnAccount ">
                    Have an account? <a href="login.php">Login</a>
                </div>
            </div>

    </header>
</body>

</html>

<?php
if(isset($_POST['submit'])){

include('connection.php');
$username = $_POST['username'];
$email = $_POST['email'];
$password = md5($_POST['password'].$_POST['email']);
$sqlinsert= "INSERT INTO users (username,email,password) 
VALUES ('$username','$email','$password')";

if( mysqli_query($conn,$sqlinsert)){
 
    header("Location: login.php");
    exit();
}
else
{
    echo "Change the username";
}
}

?> 
