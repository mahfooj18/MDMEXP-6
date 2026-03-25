<?php
include 'db.php';

$name = $_POST['name'];
$price = $_POST['price'];

$sql = "INSERT INTO foods (name, price)
        VALUES ('$name', '$price')";

if ($conn->query($sql)) {
    echo "Food Added Successfully";
} else {
    echo "Error";
}
?>