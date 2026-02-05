<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('Query failed');
    header('location:cart.php');
}

if(isset($_GET['delete_all'])){
    mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('Query failed');
    header('location:cart.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Travelling Cart</title>

   <!-- Font Awesome for Delete Cross Icon -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

   <style>
        .customize-btn {
            display: inline-block;
            background-color: #D2302C;
            color: white;
            padding: 8px 12px;
            margin-top: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
            text-align: center;
        }
        .customize-btn:hover {
            background-color: #A81F1B;
        }

        /* Delete Button Style */
        .box {
            position: relative;
        }
        .delete-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 0, 0, 0.7);
            color: white;
            font-size: 18px;
            font-weight: bold;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none;
            transition: 0.3s;
        }
        .delete-btn:hover {
            background: red;
            transform: scale(1.1);
        }
   </style>

</head>
<body>

<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Travelling Cart</h3>
    <p> <a href="home.php">Home</a> / Cart </p>
</section>

<section class="shopping-cart">

    <h1 class="title">Packages Added</h1>

    <div class="box-container">
    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('Query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
    ?>
    <div class="box">
        <!-- Delete Button in Top-Left Corner of Image -->
        <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="delete-btn" onclick="return confirm('Delete this from cart?');">
            <i class="fas fa-times"></i> 
        </a>
        <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="" class="image">
        <div class="name"><?php echo $fetch_cart['name']; ?></div>
        <div class="price">Rs.<?php echo $fetch_cart['price']; ?>/-</div>
        <div class="sub-total"> Sub-total: <span>Rs.<?php echo $sub_total = $fetch_cart['price']; ?>/-</span> </div>
        <a href="services.php" class="customize-btn" style="font-size:15px;">Customize Services</a>
    </div>
    <?php
    $grand_total += $sub_total;
        }
    }else{
        echo '<p class="empty">Your cart is empty</p>';
    }
    ?>
    </div>

    <div class="cart-total">
        <?php
            $bill_total = $_SESSION['total_price'] ?? 0;
            $final_total = $grand_total + $bill_total;
            unset($_SESSION['total_price']);

            if ($grand_total == 0) {
                $final_total = 0;
            }

            // Store Grand Total in Session
            $_SESSION['final_cart_total'] = $grand_total;
        ?>

        <p>Grand Total: <span>Rs.<?php echo number_format($final_total, 2); ?>/-</span></p>

        <a href="shop.php" class="option-btn">Book More Packages</a>
        <a href="checkout.php" class="btn <?php echo ($final_total > 0)?'':'disabled' ?>">Proceed to Checkout</a>
    </div>

</section>

<?php @include 'footer.php'; ?>

</body>
</html>
