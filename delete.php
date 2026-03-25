<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM foods WHERE id=$id");

header("Location: display.php");
?>