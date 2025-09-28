<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Custom carton and duplex box printing services. High-quality packaging, tailored sizes, professional design, and fast delivery for all your product needs.">
<meta name="keywords" content="custom carton boxes, duplex box printing, packaging solutions, product packaging, carton design, box printing services, custom packaging, printed boxes, packaging design, cardboard boxes">
    <title>WadiForPackaging&PrintingCarton</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link rel="stylesheet" href="Css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
       
</head>

<body style="background-color: #f9f9f9;">
    <header>

        <?php include('navBar.php');?>
     

    </header>
    <section>
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            
            <div class="carousel-inner">
            <?php
include('connection.php');
$page = 'index';
$query = "SELECT * FROM images WHERE page = '$page'";
$result = mysqli_query($conn, $query);
$images = [];
while ($row = mysqli_fetch_assoc($result)) {
    $images[] = $row;
}
if (count($images) > 0) {
    echo '<div class="carousel-item active">';
    echo '<img src="' . $images[0]['src'] . '" alt="' . $images[0]['name'] . '" class="d-block w-100">';
    echo '</div>';
}
for ($i = 1; $i < count($images); $i++) {
    echo '<div class="carousel-item">';
    echo '<img src="' . $images[$i]['src'] . '" alt="' . $images[$i]['name'] . '" class="d-block w-100">';
    echo '</div>';
}
?>  
    </div>




            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <section class="Ourproduct">
    <div class="ProductOrder">
    <h1 class="productHeader">Our Products</h1>

    <?php
    include('connection.php');
    $page = 'indexHeader';
    $query = "SELECT * FROM images WHERE page = '$page'";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        echo '<a href="' . $row['link'] . '">';
        echo '<img src="' . $row['src'] . '" alt="' . $row['name'] . '" class="product1">';
        echo '</a>';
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>

</html>