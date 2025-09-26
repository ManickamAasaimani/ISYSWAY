<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>saro_shopping</title>
         <!-- css -->
     <link rel="stylesheet" href="css/style.css">

     <!-- jss -->
      <script src="js/script.js"></script>

      
      <!-- font-awsewome -->
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <style>/* Header Styles */
.header {
    background-color: #333;
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    width: 100%;
    top: 0;
    left: 0;
    z-index: 1000;
}

.header_body {
    display: flex;
    align-items: center;
    width: 100%;
    justify-content: space-between;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

.navbar {
    display: flex;
    gap: 20px;
}

.navbar a {
    color: white;
    text-decoration: none;
    font-size: 18px;
    padding: 8px 12px;
    transition: 0.3s;
}

.navbar a:hover {
    background-color: #555;
    border-radius: 5px;
}

.cart {
    color: white;
    font-size: 20px;
    position: relative;
}

.cart sup {
    background-color: red;
    color: white;
    border-radius: 50%;
    padding: 4px 8px;
    font-size: 14px;
    position: absolute;
    top: -8px;
    right: -10px;
}

#menu-btn {
    display: none;
    font-size: 24px;
    cursor: pointer;
}

/* Responsive Design */
@media (max-width: 768px) {
    .navbar {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        background-color: #444;
        padding: 10px 0;
    }

    .navbar a {
        display: block;
        text-align: center;
        padding: 12px;
    }

    #menu-btn {
        display: block;
    }

    .header_body.active .navbar {
        display: flex;
    }
}</style>
  <body>
       <!-- header start -->
       <header class="header">
        <div class="header_body">
            <a href="index.php" class="logo">Smart_Shopping!</a>
            <nav class="navbar">
            <a href="index.php";>Home</a>
            <a href="about.php";>About</a>
                <a href="signup.php">Singup</a>
                 <a href="view_customer.php";>View_customer</a>
                <a href="admin.php">Admin</a>
                <a href="add_products.php" >Add_Products</a>
                <a href="view_products.php">View_Products</a>
                <a href="shop_products.php">Shop_It</a>
            </nav>
            <!-- select query -->
            <?php include "connect.php";
            $select_product = mysqli_query($db, "SELECT * FROM cart") or die('query failed');
            $row_count = mysqli_num_rows($select_product);
            ?>
            <!-- shopping cart icon -->
            <a href="cart.php" class="cart"><i class="fas fa-shopping-cart"></i><span><sup><?php echo $row_count; ?></sup></span></a>
            <div id="menu-btn" class="fas fa-bars"></div>
        </div>
    </header>
    <!-- header end -->
    <script>
document.getElementById('menu-btn').addEventListener('click', function() {
    document.querySelector('.header_body').classList.toggle('active');
});
</script>

<!-- marquee -->
<?php include"marquee.php"?>
<!--  -->

<!-- slider -->
<?php include"slider.php"?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
      <!--brand footer -->
      <?php include"brand.php"?>
    <!-- footer -->
  <?php include"footer.php"?>
</body>
</html> 