<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['update_booking'])){
   $booking_id = $_POST['booking_id'];
   $update_payment = $_POST['update_payment'];
   mysqli_query($conn, "UPDATE `bookings` SET payment_status = '$update_payment' WHERE id = '$booking_id'") or die('Query Failed');
   $message[] = 'Payment status has been updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `bookings` WHERE id = '$delete_id'") or die('Query Failed');
   header('location:admin_bookings.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Bookings</title>

   <!-- Font Awesome CDN Link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom Admin CSS -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="placed-bookings">
   <h1 class="title">Placed Bookings</h1>

   <div class="box-container">
      <?php
      
      $select_bookings = mysqli_query($conn, "SELECT * FROM `bookings`") or die('Query Failed');
      if(mysqli_num_rows($select_bookings) > 0){
         while($fetch_bookings = mysqli_fetch_assoc($select_bookings)){
      ?>
      <div class="box">
         <p> <strong>User ID:</strong> <span><?php echo $fetch_bookings['user_id']; ?></span> </p>
         <p> <strong>Placed On:</strong> <span><?php echo $fetch_bookings['placed_on']; ?></span> </p>
         <p> <strong>Name:</strong> <span><?php echo $fetch_bookings['name']; ?></span> </p>
         <p> <strong>Number:</strong> <span><?php echo $fetch_bookings['number']; ?></span> </p>
         <p> <strong>Email:</strong> <span><?php echo $fetch_bookings['email']; ?></span> </p>
         <p> <strong>Journey Start Date:</strong> <span><?php echo $fetch_bookings['journey_date']; ?></span> </p>
         <p> <strong>Address:</strong> <span><?php echo $fetch_bookings['address']; ?></span> </p>
         <p> <strong>Total Packages:</strong> <span><?php echo $fetch_bookings['total_packages']; ?></span> </p>
         <p> <strong>Total Price:</strong> <span>Rs.<?php echo $fetch_bookings['total_price']; ?>/-</span> </p>
         <p> <strong>Payment Method:</strong> <span><?php echo $fetch_bookings['method']; ?></span> </p>
         
         <form action="" method="post">
            <input type="hidden" name="booking_id" value="<?php echo $fetch_bookings['id']; ?>">
            <label for="update_payment"><strong>Update Payment Status:</strong></label>
            <select name="update_payment" required>
               <option disabled selected><?php echo $fetch_bookings['payment_status']; ?></option>
               <option value="pending">Pending</option>
               <option value="completed">Completed</option>
            </select>
            <input type="submit" name="update_booking" value="Update" class="option-btn">
            <a href="admin_bookings.php?delete=<?php echo $fetch_bookings['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
         </form>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">No bookings placed yet!</p>';
      }
      ?>
   </div>
</section>

<script src="js/admin_script.js"></script>

</body>
</html>
