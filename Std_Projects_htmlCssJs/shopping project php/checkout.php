<?php
include "connect.php";

// Fetch cart items
$select_cart_products = mysqli_query($db, "SELECT * FROM `cart`");
$grand_total = 0;

if (isset($_POST['place_order'])) {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);
    $address = mysqli_real_escape_string($db, $_POST['address']);
    $payment_method = mysqli_real_escape_string($db, $_POST['payment_method']);

    $order_query = "INSERT INTO `orders` (name, email, phone, address, payment_method, total_price) 
                    VALUES ('$name', '$email', '$phone', '$address', '$payment_method', '$grand_total')";
    
    if (mysqli_query($db, $order_query)) {
        mysqli_query($db, "DELETE FROM `cart`");
        header("Location: order_success.php");
        exit();
    } else {
        echo "<script>alert('Order failed, please try again!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "header.php"; ?>
    <div class="container my-5">
        <h2 class="text-center">Checkout</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fetch_cart_products = mysqli_fetch_assoc($select_cart_products)) { 
                    $subtotal = $fetch_cart_products['price'] * $fetch_cart_products['quantity'];
                    $grand_total += $subtotal;
                ?>
                <tr>
                    <td><?php echo $fetch_cart_products['name']; ?></td>
                    <td><?php echo $fetch_cart_products['quantity']; ?></td>
                    <td>$<?php echo number_format($subtotal, 2); ?>/-</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <h3 class="text-end">Grand Total: $<?php echo number_format($grand_total, 2); ?>/-</h3>
        
        <form method="post" class="mt-4">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control" required>
                    <option value="Credit Card">Credit Card</option>
                    <option value="PayPal">PayPal</option>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                </select>
            </div>
            <button type="submit" name="place_order" class="btn btn-primary w-100">Place Order</button>
        </form>
    </div>
    <?php include "footer.php"; ?>
</body>
</html>