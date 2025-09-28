<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Custom carton and duplex box printing services. High-quality packaging, tailored sizes, professional design, and fast delivery for all your product needs.">
<meta name="keywords" content="custom carton boxes, duplex box printing, packaging solutions, product packaging, carton design, box printing services, custom packaging, printed boxes, packaging design, cardboard boxes">
    <title>Product Page</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="Css/style.css">
    
</head>

<body>

    <header>

<?php include('navBar.php')   ?>

    </header>

    <section class="product-gallery">
        <h1>
            <div class="btn-group" style="width: 200px;">
                <button class="btn btn-secondary btn-lg dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" style="background-color: #1793bf;">
                    Our Product
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#Corrugated Carton">Corrugated Carton</a></li>
                    <li><a class="dropdown-item" href="#Duplex Carton">Duplex Carton</a></li>

                </ul>
            </div>
        </h1>
        <!-- corrugate  -->
        <div class="product-item" id="Corrugated Carton">

            <h2>Corrugated Carton</h2>
            <div class="pic">
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    <?php
include('connection.php');
$page = 'prouductCorr1';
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
                </div>
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">                
                    <?php
include('connection.php');
$page = 'productCorr2';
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
                </div>
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    <?php
include('connection.php');
$page = 'productCorr3';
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
                </div>
            </div>

            
            <div class="product-description">
  <p>Corrugated cardboard is a type of material widely used in packaging due to its light weight, durability and cost effectiveness. It consists of a corrugated layer sandwiched between two flat lined sheets. Here is a detailed explanation of its components, properties and uses:</p>

  <h4>Components of Corrugated Cardboard</h4>
  <p><strong>Corrugated Core (Intermediate):</strong> The corrugated layer inside the cardboard provides rigidity and cushioning. It is usually made from recycled paper or kraft paper.</p>
  <p><strong>Liner Boards:</strong> These are the flat outer layers that contain the corrugated core. Made from cardboard or kraft paper, they provide structural support and printable surfaces.</p>

  <h4>Types of Corrugated Cardboard</h4>
  <p><strong>Single Wall:</strong> One layer of corrugated between two liners. Common in lightweight packaging.</p>
  <p><strong>Double Wall:</strong> Two layers of corrugated with three liners, providing extra strength.</p>
  <p><strong>Triple Wall:</strong> Three layers of ridges and four liners for heavy-duty industrial use.</p>

  <h4>Types of Ridges</h4>
  <p>Ridges vary in size and thickness, which affects strength and cushioning:</p>
  <p><strong>A ridge:</strong> Larger, has excellent cushioning.</p>
  <p><strong>B ridge:</strong> Smaller, ideal for printing and folding.</p>
  <p><strong>C ridge:</strong> Most common, balances strength and cushioning.</p>
  <p><strong>E ridge:</strong> Thin and lightweight, great for small, detailed packaging.</p>
  <p><strong>F ridge:</strong> Ultra-thin, suitable for lightweight packaging.</p>

  <h4>Properties</h4>
  <p><strong>Lightweight:</strong> Easy to handle and transport.</p>
  <p><strong>Strong:</strong> Can hold a lot of weight despite being lightweight.</p>
  <p><strong>Recyclable:</strong> Made mostly from recycled materials, making it environmentally friendly.</p>
  <p><strong>Customizable:</strong> Can be cut, folded, and printed for branding.</p>
  <p><strong>Cost-effective:</strong> Affordable due to the use of recycled materials.</p>

  <h4>Applications</h4>
  <p><strong>Shipping boxes:</strong> Protect items during transit.</p>
  <p><strong>Retail packaging:</strong> Custom printed for branding.</p>
  <p><strong>Protective packaging:</strong> Used for delicate items such as electronics and glassware.</p>
  <p><strong>Displays:</strong> Point of sale displays to promote products.</p>
  <p><strong>Furniture:</strong> Lightweight and durable furniture or temporary installations.</p>

  <h4>Manufacturing Process</h4>
  <p><strong>Core:</strong> Raw material (recycled paper/kraft paper) is cored and formed into sheets.</p>
  <p><strong>Pattern forming:</strong> The patterned core is formed using heat and pressure.</p>
  <p><strong>Assembly:</strong> The patterns are glued between the lining boards.</p>
  <p><strong>Cutting and folding:</strong> Corrugated cardboard is cut into specific sizes and shapes.</p>

  <h4>Advantages</h4>
  <p><strong>Environmentally friendly:</strong> Biodegradable and recyclable.</p>
  <p><strong>Versatile:</strong> Suitable for various industries such as food, retail and logistics.</p>
  <p><strong>Protective:</strong> Shock absorbing and pressure resistant.</p>
</div>
            <div class="btnn">
                <a href="OrderForm.php#Corrugated"><button class="order-btn">Corrugated Carton
                        Order</button></a>
            </div>
        </div>
        <div class="product-item" id="Duplex Carton">
            <!-- Duplex -->
            <h2>Duplex Carton</h2>
            <div class="pic">
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    <?php
include('connection.php');
$page = 'productDup1';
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
                </div>
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    <?php
include('connection.php');
$page = 'productDup2';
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
                </div>
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    <?php
include('connection.php');
$page = 'productDup3';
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
            </div>
</div>
            <div class="product-description">
  <p><strong>Duplex cardboard</strong> consists of two layers of cardboard, usually with one side having a white or coated surface for printing and branding, while the other side is usually gray or brown.</p>
  
  <p><strong>Purpose:</strong> Designed for lightweight packaging that requires good printability and moderate durability.</p>

  <h4>Components</h4>
  <p><strong>Outer layer:</strong> Smooth, white or glossy coated surface for printing, branding or designs.</p>
  <p><strong>Inner layer:</strong> Thicker cardboard, usually gray or kraft for structure and support.</p>

  <h4>Properties</h4>
  <p><strong>Smooth finish:</strong> One side is smooth or coated, ideal for printing high-quality graphics.</p>
  <p><strong>Lightweight:</strong> Easier to handle and cost-effective for transport.</p>
  <p><strong>Durable:</strong> Provides moderate strength to hold light to medium-weight products.</p>
  <p><strong>Recyclable:</strong> Often made from recycled materials and is recyclable itself.</p>
  <p><strong>Cost-effective:</strong> Affordable compared to more durable packaging options.</p>

  <h4>Manufacturing Process</h4>
  <p><strong>Pulp:</strong> Paper pulp, often recycled, is processed to create layers.</p>
  <p><strong>Laminating:</strong> Two layers of paper are bonded together.</p>
  <p><strong>Coating:</strong> The outer surface is treated with a coating to give a smooth, glossy finish.</p>
  <p><strong>Cutting and Shaping:</strong> The duplex board is cut and folded into desired shapes.</p>

  <h4>Types of Duplex Board</h4>
  <p><strong>Coated Duplex Board:</strong> It has a glossy or matte finish on one side. Ideal for printing detailed designs.</p>
  <p><strong>Uncoated Duplex Board:</strong> It lacks a glossy finish, and is often used for industrial or secondary packaging.</p>
  <p><strong>Grey Back Duplex Board:</strong> The back side is grey, and is typically used for general packaging.</p>
  <p><strong>White Back Duplex Board:</strong> Both sides are white, and are used for luxury packaging.</p>

  <h4>Applications</h4>
  <p><strong>Food Packaging:</strong> Pizza boxes, bakery boxes, disposable food containers.</p>
  <p><strong>Consumer Goods:</strong> Toy packaging, electronics, small appliances.</p>
  <p><strong>Pharmaceuticals:</strong> Pharmaceutical boxes, healthcare product packaging.</p>
  <p><strong>Retail Packaging:</strong> Cosmetic boxes, gift boxes, display boxes.</p>
  <p><strong>Stationery:</strong> Folders, notebooks, calendars.</p>

  <h4>Advantages</h4>
  <p><strong>Customizable:</strong> Easy to cut, fold and print for unique branding.</p>
  <p><strong>Lightweight:</strong> Reduces shipping costs and handling effort.</p>
  <p><strong>Affordable:</strong> Cost effective for large scale packaging needs.</p>
  <p><strong>Eco-Friendly:</strong> Can be made from recycled materials and is biodegradable.</p>
  <p><strong>Versatile:</strong> Suitable for various industries and applications.</p>
</div>

            <div class="btnn">
                <a href="OrderForm.php#Duplex"><button class="order-btn">Deluxe Carton Order</button></a>
            </div>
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
                <h2>Follow Us</h2>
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
                        <button type="submit" name="submitt"value="submit">Send</button>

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