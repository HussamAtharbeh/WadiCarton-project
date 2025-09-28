
<?php
session_start(); 
include('connection.php');

$id = $_GET['id'];
$email = $_SESSION['email'];
$sqlCheck = "SELECT * FROM orders WHERE id = '$id' AND email = '$email'";
$resultCheck = mysqli_query($conn, $sqlCheck);

if (mysqli_num_rows($resultCheck) == 0) {
    echo "<script>alert('Access denied'); window.location.href='cart.php';</script>";
    exit();
}

$sql = 'SELECT * FROM orders WHERE id=' . $_GET['id'];
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_array($result);
if ($data != null) {
    $firstname = $data['firstname'];
    $lastname = $data['lastname'];
    $phone = $data['phone'];
    $country = $data['country'];
    $city= $data['city'];
    $street = $data['street'];
    $additional_details = $data['additional_details'];
    $corrugated_layer  = $data['corrugated_layer'];
   $corr_quantity = $data['corr_quantity'];
   $corr_length =$data['corr_length'];
   $corr_width=$data['corr_width'];
   $corr_height = $data['corr_height'];
    $corr_printing_style = $data['corr_printing_style'];
    $corr_color= $data['corr_color'];
    $corr_file = $data['corr_file'];
    $corr_add= $data['corr_additional_design'];
   $duplex_size=$data['duplex_size'];
   $duplex_quantity=$data['duplex_quantity'];
   $duplex_printing_style=$data['duplex_printing_style'];
   $duplex_color=$data['duplex_color'];
   $duplex_file = $data['duplex_file'];
   $duplex_additional_design=$data['duplex_additional_design'];
   $price=$data['price'];
} else {
    $firstname = $lastname = $phone = $country = $city = $street = $additional_details = $corr_color = $corr_add = "not found";
    $corrugated_layer = 1;
    $corr_printing_style = 'color';
}
// submit

if (isset($_POST['submit'])) {
    $id = $_GET['id'];
    $firstname = $_POST['firstname'] ?? '';
    $lastname  = $_POST['lastname']??'';
    $phone = $_POST['number']??'';
    $country = $_POST['country']?? '';
    $city = $_POST['city']??'';
    $street = $_POST['street']??'';
    $additional_details = $_POST['add']??'';
    $corrugated_layer = $_POST['Corrugatedlayer']??'';
    $corr_quantity = $_POST['corquantity']??'';
    $corr_length = $_POST['boxlength']??'';
    $corr_width  = $_POST['boxwidth']??'';
    $corr_height = $_POST['boxheight']??'';
    $corr_printing_style = $_POST['corrprintingstyle']??'';
    $corr_color  = $_POST['cor_color']??'';
    $corr_file=$_POST['corrugateddesign']??'';
    $corr_add = $_POST['corr_add']??'';
    $duplex_size  = $_POST['duplexSize']??'';
    $duplex_quantity = $_POST['dupquantity']??'';
    $duplex_printing_style = $_POST['dupprintingstyle']??'';
    $duplex_color = $_POST['dup_color']??'';
    $dup_file=$_POST['duplexdesign']??'';
    $duplex_additional_design = $_POST['dup_add']??'';
    $price = $_POST['price']??'';

    $sql = "UPDATE orders SET 
        firstname=?, lastname=?, phone=?, country=?, city=?, street=?, additional_details=?, 
        corrugated_layer=?, corr_quantity=?, corr_length=?, corr_width=?, corr_height=?, 
        corr_printing_style=?, corr_color=?, corr_additional_design=?, 
        duplex_size=?, duplex_quantity=?, duplex_printing_style=?, duplex_color=?, duplex_additional_design=?, 
        price=? 
        WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssidddssssiisssd",
        $firstname, $lastname, $phone, $country, $city, $street, $additional_details,
        $corrugated_layer, $corr_quantity, $corr_length, $corr_width, $corr_height,
        $corr_printing_style, $corr_color, $corr_add,
        $duplex_size, $duplex_quantity, $duplex_printing_style, $duplex_color, $duplex_additional_design,
        $price, $id
    );
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Order updated successfully!'); window.location.href='cart.php';</script>";
    } else {
        echo "<script>alert('Error updating order.'); window.location.href='cart.php';</script>";
    }
   
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Css/style.css">

    <title>Order Form Page</title>
  
</head>

<body>
<header>
    <?php include('navBar.php'); ?>
</header>
<section>
<div class="inputContainer">
<form action=""  method="post">
                <!-- Basic Info -->

                <div class="box" id="boxUpdate">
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
                        <input type="text" name="firstname" id="firstname" placeholder="Enter First Name*" required value="<?php echo $firstname;?>">
                    </div>
                    <div class="input">
                        <label for="lastname">Last Name*</label>
                        <input type="text" name="lastname" id="lastname" placeholder="Enter Last Name*" required value="<?php echo $lastname;?>">
                    </div>
                    <!-- <div class="input">
                        
                        <input type="hidden" name="email" id="email" placeholder="Enter Email" required>
                    </div> -->
                    <div class="input">
                        <label for="number">Phone Number*</label>
                        <input type="text" name="number" id="number" placeholder="Enter Phone*" required value="<?php echo $phone; ?>">
                    </div>

                </div>

                <!-- Delivery Location -->
                <div class="box">
                    <div class="title" id="Delivery">Delivery Location*</div>
                    <div class="input">
                        <label for="country">Country</label>
                        <input type="text" name="country" id="country" placeholder="Enter Country*" required value="<?php echo $country; ?>">
                    </div>
                    <div class="input">
                        <label for="city">City*</label>
                        <input type="text" name="city" id="city" placeholder="Enter City*" required value="<?php echo $city; ?>">
                    </div>
                    <div class="input">
                        <label for="street">Street Address</label>
                        <input type="text" name="street" id="street" placeholder="Enter Street"  value="<?php echo $street; ?>">
                    </div>
                    <div class="input">
                        <label for="add">Additional Details</label>
                        <textarea id="add" name="add" rows="4" placeholder="Add Any Additional Details" ><?php echo $additional_details; ?></textarea>
                    </div>
                </div>

                <!-- Corrugated -->
                <div class="box">
                    <div class="title" id="Corrugated">Corrugated</div>
                    <div class="input">
                        <label for="Corrugatedlayer">Corrugated Layer</label>
                        <select name="Corrugatedlayer" id="corrugatedlayer">
                            <option value="select">Select Layer</option>
                            <option value="layer1" <?php if($corrugated_layer == 'layer1') echo 'selected'; ?>>1</option>
                            <option value="layer2" <?php if($corrugated_layer == 'layer2') echo 'selected'; ?>>2</option>
                            <option value="layer3" <?php if($corrugated_layer == 'layer3') echo 'selected'; ?>>3</option>
                        </select>
                    </div>
                    <div class="input">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="corquantity" id="corquantity" min="100" placeholder="Enter Quantity" value="<?php echo $corr_quantity; ?>">
                        <small id="sizeError1" >Size must be  100 or above.</small>
                   
                    </div>
                    <div class="input">
                        <label for="boxlength">Box Length (cm)</label>
                        <input type="number" name="boxlength" id="boxlength" placeholder="Enter Length" value="<?php echo $corr_length; ?>">
                    </div>
                    <div class="input">
                        <label for="boxwidth">Box Width (cm)</label>
                        <input type="number" name="boxwidth" id="boxwidth" placeholder="Enter Width" value="<?php echo $corr_width; ?>">
                    </div>
                    <div class="input">
                        <label for="boxheight">Box Height (cm)</label>
                        <input type="number" name="boxheight" id="boxheight" placeholder="Enter Height" value="<?php echo $corr_height; ?>">
                    </div>
                    <div class="input">
                        <label for="printingstyle">Printing Style</label>
                        <select name="corrprintingstyle" id="printingStyle1">
                            <option value="select1">Select Style</option>
                            <option value="color1" <?php if($corr_printing_style == 'color1') echo 'selected'; ?>>Color</option>
                            <option value="custom1" <?php if($corr_printing_style == 'custom1') echo 'selected'; ?>>Custom Design</option>
                        </select>
                    </div>
                    <div class="input hidden1" id="colorInput1">
                        <label for="color">Color</label>
                        <input type="text" name="cor_color" id="color" placeholder="Enter Color" value="<?php echo $corr_color; ?>">
                    </div>
                    <div class="input hidden1" id="fileInput1">
                        <label for="corrugateddesign">Send Design</label>
                        <input type="file" name="corrugateddesign" id="corrugateddesign">
                        <small><?php echo $corr_file ?></small>
                    </div>
                    <div class="input">
                        <label for="add">Additional Design</label>
                        <textarea id="add" name="corr_add" rows="4" placeholder="Add Any Additional Design" ><?php echo $corr_add; ?></textarea>
                    </div>
                </div>
 
                <!-- Duplex -->
                <div class="box">
                    <div class="title" id="Duplex">Duplex</div>
                    <div class="input">
                        <label for="duplexSize">Size (100g-350g)</label>
                        <input type="number" name="duplexSize" id="duplexSize" placeholder="Enter Size" min="100"
                            max="350" value="<?php echo $duplex_size; ?>">
                            <small id="sizeError" >Size must be between 100 and 350.</small>
                    </div>
                    <div class="input">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="dupquantity" id="dupquantity" min="100" placeholder="Enter Quantity" value="<?php echo $duplex_quantity; ?>">
                        <small id="sizeError2" >Size must be  100 or above.</small>
                    </div>
                    <div class="input">
                        <label for="printingstyle">Printing Style</label>
                        <select name="dupprintingstyle" id="printingStyle2">
                            <option value="select">Select Style</option>
                            <option value="color" <?php if($duplex_printing_style == 'color') echo 'selected'; ?>>Color</option>
                            <option value="custom" <?php if($duplex_printing_style == 'custom') echo 'selected'; ?>>Custom Design</option>
                        </select>
                    </div>
                    <div class="input hidden2" id="colorInput2">
                        <label for="color">Color</label>
                        <input type="text" name="dup_color" id="color" placeholder="Enter Color" value="<?php echo $duplex_color; ?>">
                    </div>
                    <div class="input hidden2" id="fileInput2">
                        <label for="duplexdesign">Send Design</label>
                        <input type="file" name="duplexdesign" id="duplexdesign">
                        <small><?php echo $duplex_file ?></small>
                    </div>
                    <div class="input">
                        <label for="add">Additional Design</label>
                        <textarea id="add" name="dup_add" rows="4" placeholder="Add Any Additional Design" ><?php echo $duplex_additional_design; ?></textarea>
                    </div>
                </div>

                <!-- Price Section -->
                <div id="price-section">
                    <h2>Price</h2>
                    <div id="price">Estimated Price: JD 0</div>
                    <input  type="hidden" name="price" id="priceInput" value="<?php echo $price; ?>">
                </div>

                <!-- Buttons -->
                <div class="btn1">
                    <button type="submit" name="submit" class="btn_sub">Save</button>
                </div>
            </form>
        </div>
        </section>
        <script src="JS/price.js"></script>
        <script src="JS/message.js"></script>

</body>

</html>
