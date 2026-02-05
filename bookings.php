<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Booked Packages</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Your Booked Packages</h3>
    <p> <a href="home.php">Home</a> / Bookings </p>
</section>

<section class="placed-bookings">

    <h1 class="title">Your Bookings</h1>

    <div class="box-container">

    <?php
        $select_bookings = mysqli_query($conn, "SELECT * FROM `bookings` WHERE user_id = '$user_id'") or die('Query failed');
        if(mysqli_num_rows($select_bookings) > 0){
            while($fetch_bookings = mysqli_fetch_assoc($select_bookings)){

                // Fetch grand total from session (stored from cart)
                $cart_total = $_SESSION['final_cart_total'] ?? 0;
    ?>
    <div class="box">
        <p> Placed on : <span><?php echo $fetch_bookings['placed_on']; ?></span> </p>
        <p> Journey Start Date : <span><?php echo $fetch_bookings['journey_date']; ?></span> </p>

        <p> Name : <span><?php echo $fetch_bookings['name']; ?></span> </p>
        <p> Number : <span><?php echo $fetch_bookings['number']; ?></span> </p>
        <p> Email : <span><?php echo $fetch_bookings['email']; ?></span> </p>
        <p> Address : <span><?php echo $fetch_bookings['address']; ?></span> </p>
        <p> Payment Method : <span><?php echo $fetch_bookings['method']; ?></span> </p>
        <p> Your Bookings : <span><?php echo $fetch_bookings['total_packages']; ?></span> </p>
        
        <!-- Updated Total Price -->
        <p> Total Price : <span>Rs.<?php echo number_format($cart_total, 2); ?>/-</span> </p>
        
        <p> Payment Status : 
            <span style="color:<?php echo ($fetch_bookings['payment_status'] == 'pending') ? 'tomato' : 'green'; ?>">
                <?php echo $fetch_bookings['payment_status']; ?>
            </span> 
        </p>
    </div>
    <?php
        }
    }else{
        echo '<p class="empty">No bookings placed yet!</p>';
    }
    ?>
    </div>

</section>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
