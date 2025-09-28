<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link rel="stylesheet" href="Css/style.css">
    
    

</head>
<body>
    <header>
<?php
    include('navBar.php');
    ?>
</header>
   <section style="margin-top:200px;">
    <div class="cart-container">
   <?php
   
include('connection.php');

$emailUser = $_SESSION['email'] ?? '';

 
$pageImage= 'cart';
$queryImage = "SELECT *FROM images Where page ='$pageImage'";
$resultImage = mysqli_query($conn,$queryImage);

$sql = "SELECT * FROM orders WHERE email = '$emailUser'";
$result = mysqli_query($conn, $sql);
$rowImage = mysqli_fetch_assoc($resultImage);

if (mysqli_num_rows($result) > 0) {
    while($rowUser = mysqli_fetch_assoc($result)) {
        echo '<div class="cart-box">';
        echo' <img src="'.$rowImage['src'].'" alt="'.$rowImage['name'].'" class="logo">';
        echo '<p><strong>Name:</strong> ' . $rowUser['firstname'] . ' ' . $rowUser['lastname'] . '</p>';
        echo '<p><strong>Price:</strong> ' . $rowUser['price'] . ' JD</p>';
        echo '<a href="update.php?id='.$rowUser['id'].'"><button>Edit</button></a>';
        echo '<a href="delete.php?id=' . $rowUser['id'] . '"><button>Delete</button></a>';
        echo '<a href="delete.php?id=' . $rowUser['id'] . '"><button id="pay">Pay</button></a>';
        echo '</div>';
    }
} else {
    echo 'No orders found.';
}
?>
</div>
</section>

<footer class="footer">
        <div id="AboutUs" class="AboutUs">
            <h1>About WADI Packaging</h1>
            <p id=" About" style="font-size: 20px; font-weight: 500;">
                At Wadi, we pride ourselves on offering a comprehensive range of efficient carton services,
                backed by advanced
                technology and a responsive team. We specialize in producing folding carton boxes of all sizes at
                competitive prices
                with guaranteed on-time delivery. With state-of-the-art printing capabilities, we cater to both small
                and large
                projects, aiming to exceed customer expectations. Our mission is to become the most trusted and valuable
                provider of
                carton packaging solutions to our diverse clientele.</p>
        </div>
        <div class="followContact">
            <div id="Follow" class="Follow">
                <h2 id="followUS">Follow Us</h2>
                <a href="https://www.facebook.com/share/1HS4vMobdg/"> <i class="fa-brands fa-facebook" style="color: blue;"></i></a>
               <a href="https://www.instagram.com/h_3atharbeh7?igsh=MW02cGVqcms2OXk1aQ=="> <i class="fa-brands fa-instagram" style="color: #C13584;"></i></a>
                <a href="https://x.com/HUSSAM173031076?t=RdrR6bri80rkifnZXj6zkA&s=09"><i class="fa-brands fa-twitter" style="color: blue;"></i></a>
            </div>
            <div id="contact">
                <h2>Contacts</h2>
                <div class="Feedback">
                    <h5>Feedback</h5>
                    <form action="" method="post">
                        <label for="name">Name:</label>
                        <input type="text" name="namee" id="name">
                        <label for="email">Email:</label>
                        <input type="email" name="emaill" id="email">
                        <label for="message">Message:</label>
                        <textarea name="messagee" id="message" rows="4"></textarea>
                        <button type="reset" value="reset">Clear</button>
                        <button type="submit" name="submitt" value="submit">Send</button>

                    </form>
                    <p>Phone: <a href="tel:+962795140439">0795140439</a></p>
                    <p>Email: <a href="email:hussamoatharbeh@gmail.com">info@Wadi.com</a></p>
                </div>
<?php
include('feedback.php');
?>
            </div>
        </div>
        <div class="copy">
            <h5>&copy; 2024 Wadi Company. All rights reserved.</h5>
        </div>
    </footer>
    <script src="JS/price.js"></script>
    <script src="JS/message.js"></script>
</body>
</html>