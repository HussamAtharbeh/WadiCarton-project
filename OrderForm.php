
<?php
session_start();

if (!isset($_SESSION['email'])) {
    echo "<script>alert('You must be logged in to place an order.'); window.location.href = 'login.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Custom carton and duplex box printing services. High-quality packaging, tailored sizes, professional design, and fast delivery for all your product needs.">
<meta name="keywords" content="custom carton boxes, duplex box printing, packaging solutions, product packaging, carton design, box printing services, custom packaging, printed boxes, packaging design, cardboard boxes">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="Css/style.css">
       
    <title>Order Form Page</title>
    
</head>

<body>
    <header>
    

        <?php  include('navBar.php')  ?>
    </header>
    <section id="head">

        <h1 id="btn-h">

            <div class="btn-group" id="btn-group" style="width: 200px;">
                <button class="btn btn-secondary btn-lg dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" style="background-color: #1793bf;">
                    Cardboard Order
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#Basic">Basic Info</a></li>
                    <li><a class="dropdown-item" href="#Delivery">Delivery Location</a></li>
                    <li><a class="dropdown-item" href="#Corrugated">Corrugated Order</a></li>
                    <li><a class="dropdown-item" href="#Duplex">Duplex Order</a></li>
                    <li><a class="dropdown-item" href="#price-section">Price</a></li>
                </ul>
            </div>
        </h1>
    </section>
    <section>
        <div class="inputContainer">
            <form action=""  method="post">
                <!-- Basic Info -->

                <div class="box">
                <?php
    include('connection.php');
    $page= 'navBar';
    $query = "SELECT *FROM images Where page ='$page'";
    $result = mysqli_query($conn,$query);
    while($row = mysqli_fetch_assoc($result)){
   echo' <img src="'.$row['src'].'" alt="'.$row['name'].'" class="logo">';
}
    ?>
                    <div class="title" id="Basic">Basic Info</div>
                    <div class="input">
                        <label for="firstname">First Name*</label>
                        <input type="text" name="firstname" id="firstname" placeholder="Enter First Name*" required>
                    </div>
                    <div class="input">
                        <label for="lastname">Last Name*</label>
                        <input type="text" name="lastname" id="lastname" placeholder="Enter Last Name*" required>
                    </div>
                    <!-- <div class="input">
                        
                        <input type="hidden" name="email" id="email" placeholder="Enter Email" required>
                    </div> -->
                    <div class="input">
                        <label for="number">Phone Number*</label>
                        <input type="text" name="number" id="number" placeholder="Enter Phone*" required>
                    </div>

                </div>

                <!-- Delivery Location -->
                <div class="box">
                    <div class="title" id="Delivery">Delivery Location</div>
                    <div class="input">
                        <label for="country">Country*</label>
                        <input type="text" name="country" id="country" placeholder="Enter Country*" required>
                    </div>
                    <div class="input">
                        <label for="city">City*</label>
                        <input type="text" name="city" id="city" placeholder="Enter City*" required>
                    </div>
                    <div class="input">
                        <label for="street">Street Address</label>
                        <input type="text" name="street" id="street" placeholder="Enter Street">
                    </div>
                    <div class="input">
                        <label for="add">Additional Details</label>
                        <textarea id="add" name="add" rows="4" placeholder="Add Any Additional Details"></textarea>
                    </div>
                </div>

                <!-- Corrugated -->
                <div class="box">
                    <div class="title" id="Corrugated">Corrugated</div>
                    <div class="input">
                        <label for="Corrugatedlayer">Corrugated Layer</label>
                        <select name="Corrugatedlayer" id="corrugatedlayer">
                            <option value="select">Select Layer</option>
                            <option value="layer1">1</option>
                            <option value="layer2">2</option>
                            <option value="layer3">3</option>
                        </select>
                    </div>
                    <div class="input">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="corquantity" id="corquantity" min="100" placeholder="Enter Quantity">
                        <small id="sizeError1" >Size must be  100 or above .</small>
                    </div>
                    <div class="input">
                        <label for="boxlength">Box Length (cm)</label>
                        <input type="number" name="boxlength" id="boxlength" placeholder="Enter Length">
                    </div>
                    <div class="input">
                        <label for="boxwidth">Box Width (cm)</label>
                        <input type="number" name="boxwidth" id="boxwidth" placeholder="Enter Width">
                    </div>
                    <div class="input">
                        <label for="boxheight">Box Height (cm)</label>
                        <input type="number" name="boxheight" id="boxheight" placeholder="Enter Height">
                    </div>
                    <div class="input">
                        <label for="printingstyle">Printing Style</label>
                        <select name="corrprintingstyle" id="printingStyle1">
                            <option value="select1">Select Style</option>
                            <option value="color1">Color</option>
                            <option value="custom1">Custom Design</option>
                        </select>
                    </div>
                    <div class="input hidden1" id="colorInput1">
                        <label for="color">Color</label>
                        <input type="text" name="cor_color" id="color" placeholder="Enter Color">
                    </div>
                    <div class="input hidden1" id="fileInput1">
                        <label for="corrugateddesign">Send Design</label>
                        <input type="file" name="corrugateddesign" id="corrugateddesign">
                    </div>
                    <div class="input">
                        <label for="add">Additional Design</label>
                        <textarea id="add" name="corr_add" rows="4" placeholder="Add Any Additional Design"></textarea>
                    </div>
                </div>
 
                <!-- Duplex -->
                <div class="box">
                    <div class="title" id="Duplex">Duplex</div>
                    <div class="input">
                        <label for="duplexSize">Size (100g-350g)</label>
                        <input type="number" name="duplexSize" id="duplexSize" placeholder="Enter Size" min="100"
                            max="350">
                            <small id="sizeError" >Size must be between 100 and 350.</small>
                    </div>
                    <div class="input">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="dupquantity" id="dupquantity" min="100" placeholder="Enter Quantity">
                        <small id="sizeError2" >Size must be  100 or above.</small>
                    </div>
                    <div class="input">
                        <label for="printingstyle">Printing Style</label>
                        <select name="dupprintingstyle" id="printingStyle2">
                            <option value="select">Select Style</option>
                            <option value="color">Color</option>
                            <option value="custom">Custom Design</option>
                        </select>
                    </div>
                    <div class="input hidden2" id="colorInput2">
                        <label for="color">Color</label>
                        <input type="text" name="dup_color" id="color" placeholder="Enter Color">
                    </div>
                    <div class="input hidden2" id="fileInput2">
                        <label for="duplexdesign">Send Design</label>
                        <input type="file" name="duplexdesign" id="duplexdesign">
                    </div>
                    <div class="input">
                        <label for="add">Additional Design</label>
                        <textarea id="add" name="dup_add" rows="4" placeholder="Add Any Additional Design"></textarea>
                    </div>
                </div>

                <!-- Price Section -->
                <div id="price-section">
                    <h2>Price</h2>
                    <div id="price">Estimated Price: JD 0</div>
                    <input  type="hidden" name="price" id="priceInput" value="0">
                </div>

                <!-- Buttons -->
                <div class="btn1">
                    <button type="reset" class="btn_rest">Clear</button>
                    <button type="submit" name="submit" class="btn_sub">Send</button>
                </div>
            </form>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
      <script src="JS/price.js"></script>
      <script src="JS/message.js"></script>
    
</body>

</html>

 
<?php

if(isset($_POST['submit'])){
include('connection.php');
$firstname = $_POST['firstname']??'';
$lastname = $_POST['lastname']??'';
$email = $_SESSION['email']??'';
$number =$_POST['number']??'';
$country = $_POST['country']??'';
$city = $_POST['city']?? '';
$street = $_POST['street']?? '';
$additional_details = $_POST['add']?? '';
$corrugated_layer =$_POST['Corrugatedlayer']?? '';
$corr_quantity = $_POST['corquantity']?? '';
$corr_length = $_POST['boxlength']?? '';
$corr_width = $_POST['boxwidth']?? '';
$corr_height= $_POST['boxheight']?? '';
$corr_printing_style= $_POST['corrprintingstyle']?? '';
$corr_color=$_POST['cor_color']?? '';
$corr_file=$_POST['corrugateddesign'] ?? '';
$corr_additional_design= $_POST['corr_add']?? '';
$duplex_size = $_POST['duplexSize']?? '';
$duplex_quantity= $_POST['dupquantity']?? '';
$duplex_printing_style= $_POST['dupprintingstyle']?? '';
$duplex_color= $_POST['dup_color']?? '';
$duplex_file= $_POST['duplexdesign']?? '';
$duplex_additional_design= $_POST['dup_add']?? '';
$price= $_POST['price']??'';

$sqlinsert = "INSERT into orders (firstname,lastname,email,phone,country,city,street,additional_details,
corrugated_layer,corr_quantity,	corr_length,corr_width,corr_height,corr_printing_style,corr_color,corr_file,corr_additional_design,
duplex_size,duplex_quantity,duplex_printing_style,duplex_color,duplex_file,duplex_additional_design,price) Values
('$firstname','$lastname ','$email','$number','$country','$city','$street','$additional_details','$corrugated_layer','$corr_quantity',
'$corr_length','$corr_width','$corr_height','$corr_printing_style','$corr_color','$corr_file','$corr_additional_design','$duplex_size',
'$duplex_quantity','$duplex_printing_style','$duplex_color','$duplex_file','$duplex_additional_design','$price')";

$result = mysqli_query($conn,$sqlinsert);
if($result){
 echo "<script>alert('Order submited successfully!'); window.location.href='cart.php';</script>";   
 
}
else{
    echo "<script>alert('Error submited order.');</script>";
}
}

?>

