<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
   
    header('Location:index.php'); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/style.css">
    
    <title>Admin Page</title>

    <style>
        * {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-image: url('Image/backgroundLogin.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;

        }

    </style>
</head>
<body>



 
<div class="inputContainer">


            <form action=""  method="post">
           
                <div class="box" id="admin">

                <?php
    include('connection.php');
    $page= 'navBar';
    $query = "SELECT *FROM images Where page ='$page'";
    $result = mysqli_query($conn,$query);
    while($row = mysqli_fetch_assoc($result)){
   echo' <img src="'.$row['src'].'" alt="'.$row['name'].'" class="logo">';
}
    ?>
   
<div class="adminLogoutContainer">
  <a href="logout.php" id="logoutMsg" class="adminLogout">Log out</a>
</div>

                    <div class="title" id="Basic">Insert Image</div>
                    <div class="input">
                        <label for="ImageName"></label>
                        <input type="text" name="ImageName" id="ImageName" placeholder="Enter Name of image" required>
                    </div>
                    <div class="input">
                        <label for="ImageFile"></label>
                        <input type="file" name="ImageFile" id="ImageFile" required>
                    </div>
                    <div class="input">
                        <label for="ImagePage"></label>
                        <input type="text" name="ImagePage" id="ImagePage" placeholder="Enter page of image" required>
                    </div>
                    <div class="input">
                        <label for="ImageLink"></label>
                        <input type="text" name="ImageLink" id="ImageLink" placeholder="Enter link of image" required>
                    </div>
                    <div class="btn1">
                    <button type="reset" class="btn_rest">Clear</button>
                    <button type="submit" name="submit" class="btn_sub">Send</button>
                </div>
                </div>
    </div>
</body>
<script src="JS/message.js"></script>
</html>
<?php

if(isset($_POST['submit'])){
 include('connection.php');
 $ImageName = $_POST['ImageName'];
 $ImageFile = $_POST['ImageFile'];
 $ImagePage = $_POST['ImagePage'];
 $ImageLink = $_POST['ImageLink'];

 $sqlinsert = "INSERT INTO images (name,src,page,link)
 values ('$ImageName','Image/$ImageFile','$ImagePage','$ImageLink')";

if(mysqli_query($conn,$sqlinsert)){
 echo "<script>alert('Images Submited Successfully.');</script>";
}
else{
    echo "<script>alert('Error Submited Images.');</script>";
}
}



?>