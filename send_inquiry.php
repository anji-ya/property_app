<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and clean data from the form
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // SQL to insert the inquiry into your database
    $sql = "INSERT INTO inquiries (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        // Show success message and redirect back to the property page
        echo "<script>alert('Thank you! Your inquiry has been sent.'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>