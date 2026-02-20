<?php
$conn = mysqli_connect("localhost", "root", "", "property_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>