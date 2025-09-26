<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "header.php"; ?>

    <div class="container text-center my-5">
        <h1 class="text-success">🎉 Order Placed Successfully! 🎉</h1>
        <p class="fs-5 mt-3">Thank you for your purchase. Your order has been placed successfully.</p>
        <p class="fs-6">We will process your order soon and notify you via email.</p>

        <div class="mt-4">
            <a href="index.php" class="btn btn-primary">Return to Home</a>
            <a href="shop_products.php" class="btn btn-outline-success">Continue Shopping</a>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>
