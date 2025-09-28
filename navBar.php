<?php
session_start();
include('connection.php');
$email = $_SESSION['email'];
$count = 0;

if (!empty($email)) {
    $sql = "SELECT COUNT(id) AS total FROM orders WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $count = $row['total'];
    }
}

?>

<nav class="Navigation">

<div class="logo">
    <?php
    include('connection.php');
    $page= 'navBar';
    $query = "SELECT *FROM images Where page ='$page'";
    $result = mysqli_query($conn,$query);
    while($row = mysqli_fetch_assoc($result)){
   echo' <img src="'.$row['src'].'" alt="'.$row['name'].'" class="logo">';
}
    ?>
</div>
<div class="links" id="navLinks">
    <a href="index.php">Home</a>

    <a href="product.php">Product</a>
    <a href="OrderForm.php">Order</a>
    <a href="#AboutUs">About Us</a>
    <a href="#contact">Contact</a>
  
    <?php
    if(isset($_SESSION['email'])){
echo '<a href="logout.php" id="logoutMsg">Log out</a>';
}
else{
    echo '<a href="login.php">Login</a>';
}
 
    ?>
        <a href="cart.php" id="cartDes" class="cart-wrapper">
            <i class="fa-solid fa-cart-shopping"></i>
            <span id="cart-count"> <?php  echo $count ?></span> 
        </a>

    </div>
    <div class="icons">
      <a href="cart.php" id="cartPhone"><i class="fa-solid fa-cart-shopping"></i>
      <span id="cart-count"> <?php  echo $count ?></span> 
    </a>
        <i class="fa-solid fa-bars menu-toggle" onclick="toggleMenu()"></i>
    </div>

</nav>






    