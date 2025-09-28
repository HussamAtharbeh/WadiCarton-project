
<?php
if(isset($_POST['submitt'])){
include('connection.php');
$name = $_POST['namee'] ?? '';
$email = $_POST['emaill'] ?? '';
$message = $_POST['messagee'] ?? '';
$sqlinsert = "INSERT into feedback(namee,emaill,messagee)
values ('$name','$email','$message')";
if(mysqli_query($conn,$sqlinsert)){
    echo 'success';
}
else{
    echo 'error';
}
}
?>
