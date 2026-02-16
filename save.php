<?php
require('./connection.php');

if (isset($_POST['save'])){
$Customer_id = $_POST['CI'];
$Customer_Name = $_POST['CN'];
$Address = $_POST['AD'];
$Order = $_POST['OR'];
$Price = $_POST['PR'];
$Contact_Number = $_POST['CTN'];

$querryCreate = "INSERT INTO bsis5tbl  VALUES ('$Customer_id', '$Customer_Name', '$Address', '$Order', '$Price','$Contact_Number')";
$sqlCreate = mysqli_query($connection, $querryCreate);
        
    
echo '<script>alert("Successfully Created!");</script>';
}

?>