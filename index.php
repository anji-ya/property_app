<?php 
// 1. Link to your database connection file
include('db.php'); 

// 2. Fetch the first property listing from your database
// This matches your ER Diagram's "Property" entity
$sql = "SELECT * FROM listings LIMIT 1";
$result = mysqli_query($conn, $sql);
$property = mysqli_fetch_assoc($result);

// 3. Error handling if the database is empty
if (!$property) {
    echo "No property found. Please add a listing in phpMyAdmin first!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $property['title']; ?> - Property Finding App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .property-img { height: 400px; object-fit: cover; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Property Finding App</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <img src="images/<?php echo $property['image_path']; ?>" class="card-img-top property-img" alt="Property">
                <div class="card-body">
                    <h2 class="text-primary"><?php echo $property['title']; ?></h2>
                    <p class="text-muted"><strong>Location:</strong> <?php echo $property['location']; ?></p>
                    <hr>
                    <h5>Description</h5>
                    <p><?php echo $property['description']; ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm p-4 mb-4">
                <h3 class="text-success">Rs. <?php echo number_format($property['price'], 2); ?></h3>
                <p class="badge bg-info text-dark">Status: Available</p>
                <hr>
                <h5>Inquire About This Property</h5>
                <form action="send_inquiry.php" method="POST">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="4" placeholder="Ask about this property..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-muted">
    &copy; 2026 Property Finding App - Iterative Model Phase 1
</footer>

</body>
</html>