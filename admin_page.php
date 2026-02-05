<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard</title>

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom Admin CSS -->
   <link rel="stylesheet" href="css/admin_style.css">

   <style>
      .box-container {
         display: flex;
         flex-wrap: wrap;
         justify-content: center;
         gap: 20px;
      }
      .box {
         background: white;
         padding: 20px;
         box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
         border-radius: 8px;
         text-align: center;
         min-width: 250px;
      }
      .box h3 {
         font-size: 24px;
         color: #D2302C;
      }
      .box p {
         font-size: 18px;
         margin-top: 5px;
         font-weight: bold;
      }
   </style>

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="dashboard">
   <h1 class="title">Admin Dashboard</h1>

   <div class="box-container">

      <!-- Total Pending Payments (Packages + Services) -->
      <div class="box">
         <?php
            $total_pendings = 0;
            // Pending packages
            $select_pendings = mysqli_query($conn, "SELECT total_price FROM `bookings` WHERE payment_status = 'pending'") or die('Query Failed');
            while ($fetch_pendings = mysqli_fetch_assoc($select_pendings)) {
               $total_pendings += $fetch_pendings['total_price'];
            }
            // Pending services
            $select_services_pending = mysqli_query($conn, "SELECT total_bill FROM `services` WHERE status = 'pending'") or die('Query Failed');
            while ($fetch_services = mysqli_fetch_assoc($select_services_pending)) {
               $total_pendings += $fetch_services['total_bill'];
            }
         ?>
         <h3>₹<?php echo number_format($total_pendings, 2); ?></h3>
         <p>Total Pending Payments</p>
      </div>

      <!-- Total Completed Payments (Packages + Services) -->
      <div class="box">
         <?php
            $total_completes = 0;
            // Completed packages
            $select_completes = mysqli_query($conn, "SELECT total_price FROM `bookings` WHERE payment_status = 'completed'") or die('Query Failed');
            while ($fetch_completes = mysqli_fetch_assoc($select_completes)) {
               $total_completes += $fetch_completes['total_price'];
            }
            // Completed services
            $select_services_completed = mysqli_query($conn, "SELECT total_bill FROM `services` WHERE status = 'completed'") or die('Query Failed');
            while ($fetch_services = mysqli_fetch_assoc($select_services_completed)) {
               $total_completes += $fetch_services['total_bill'];
            }
         ?>
         <h3>₹<?php echo number_format($total_completes, 2); ?></h3>
         <p>Completed Payments</p>
      </div>

      <div class="box">
         <?php
            $select_services = mysqli_query($conn, "SELECT * FROM `services`") or die('Query Failed');
            $number_of_services = mysqli_num_rows($select_services);
         ?>
         <h3><?php echo $number_of_services; ?></h3>
         <p>Services Booked</p>
      </div>

      <div class="box">
         <?php
            $select_bookings = mysqli_query($conn, "SELECT * FROM `bookings`") or die('Query Failed');
            $number_of_bookings = mysqli_num_rows($select_bookings);
         ?>
         <h3><?php echo $number_of_bookings; ?></h3>
         <p>Packages Booked</p>
      </div>

      <div class="box">
         <?php
            $select_packages = mysqli_query($conn, "SELECT * FROM `packages`") or die('Query Failed');
            $number_of_packages = mysqli_num_rows($select_packages);
         ?>
         <h3><?php echo $number_of_packages; ?></h3>
         <p>Packages Added</p>
      </div>

      <div class="box">
         <?php
            $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'user'") or die('Query Failed');
            $number_of_users = mysqli_num_rows($select_users);
         ?>
         <h3><?php echo $number_of_users; ?></h3>
         <p>Normal Users</p>
      </div>

      <div class="box">
         <?php
            $select_admin = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'admin'") or die('Query Failed');
            $number_of_admin = mysqli_num_rows($select_admin);
         ?>
         <h3><?php echo $number_of_admin; ?></h3>
         <p>Admin Users</p>
      </div>

      <div class="box">
         <?php
            $select_messages = mysqli_query($conn, "SELECT * FROM `message`") or die('Query Failed');
            $number_of_messages = mysqli_num_rows($select_messages);
         ?>
         <h3><?php echo $number_of_messages; ?></h3>
         <p>New Messages</p>
      </div>

   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>
