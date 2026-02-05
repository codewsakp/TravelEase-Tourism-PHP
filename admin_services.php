<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
}

// Update payment status
if (isset($_POST['update_payment'])) {
    $service_id = $_POST['service_id'];
    $update_status = $_POST['update_status'];
    
    // Fetch the service details
    $query = mysqli_query($conn, "SELECT * FROM services WHERE id = '$service_id'") or die('Query Failed');
    $service = mysqli_fetch_assoc($query);
    $service_amount = $service['total_bill'];
    
    if ($update_status == "completed") {
        // Move amount from pending to completed
        mysqli_query($conn, "UPDATE services SET status = 'completed' WHERE id = '$service_id'") or die('Query Failed');
        mysqli_query($conn, "UPDATE bookings SET payment_status = 'completed' WHERE id = '$service_id'") or die('Query Failed');
    } else {
        // Move amount back to pending
        mysqli_query($conn, "UPDATE services SET status = 'pending' WHERE id = '$service_id'") or die('Query Failed');
        mysqli_query($conn, "UPDATE bookings SET payment_status = 'pending' WHERE id = '$service_id'") or die('Query Failed');
    }

    // Set success message
    $_SESSION['success_message'] = "Service status updated successfully!";
    header('location:admin_services.php');
    exit();
}

// Delete service booking
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    // Fetch the service amount before deletion
    $query = mysqli_query($conn, "SELECT * FROM services WHERE id = '$delete_id'") or die('Query Failed');
    $service = mysqli_fetch_assoc($query);
    $service_amount = $service['total_bill'];
    $service_status = $service['status'];

    // Delete the service
    mysqli_query($conn, "DELETE FROM services WHERE id = '$delete_id'") or die('Query Failed');

    // Remove from completed or pending totals
    if ($service_status == 'completed') {
        $_SESSION['total_completes'] -= $service_amount;
    } else {
        $_SESSION['total_pendings'] -= $service_amount;
    }

    $_SESSION['success_message'] = "Service booking deleted successfully!";
    header('location:admin_services.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Service Bookings</title>
    <link rel="stylesheet" href="css/admin_style.css">
    <style>
        .success-message {
            background-color: #28a745;
            color: white;
            padding: 10px;
            text-align: center;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .box {
            background: white;
            padding: 15px;
            margin: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            text-align: left;
        }
        .box p {
            font-size: 16px;
            margin: 5px 0;
        }
        .status-pending {
            color: red;
            font-weight: bold;
        }
        .status-completed {
            color: green;
            font-weight: bold;
        }
        .option-btn, .delete-btn {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }
        .option-btn {
            background-color: #D2302C;
            color: white;
        }
        .option-btn:hover {
            background-color: #A1201F;
        }
        .delete-btn {
            background-color: #d9534f;
            color: white;
        }
        .delete-btn:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="service-bookings">
    <h1 class="title">Manage Service Bookings</h1>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<p class="success-message">' . $_SESSION['success_message'] . '</p>';
        unset($_SESSION['success_message']);
    }
    ?>

    <div class="box-container">
        <?php
        $select_services = mysqli_query($conn, "SELECT * FROM services") or die('Query Failed');
        if (mysqli_num_rows($select_services) > 0) {
            while ($fetch_service = mysqli_fetch_assoc($select_services)) {
        ?>
        <div class="box">
            <p><strong>User ID:</strong> <?php echo $fetch_service['user_id']; ?> </p>
            <p><strong>Destination:</strong> <?php echo $fetch_service['destination']; ?> </p>
            <p><strong>Services:</strong> <?php echo $fetch_service['selected_services']; ?> </p>
            <p><strong>Journey Date:</strong> <?php echo $fetch_service['journey_date']; ?> </p>
            <p><strong>Total Price:</strong> ₹<?php echo number_format($fetch_service['total_bill'], 2); ?> </p>
            <p><strong>Status:</strong> 
                <span class="<?php echo ($fetch_service['status'] == 'pending') ? 'status-pending' : 'status-completed'; ?>">
                    <?php echo ucfirst($fetch_service['status']); ?>
                </span>
            </p>
            <form action="" method="post">
                <input type="hidden" name="service_id" value="<?php echo $fetch_service['id']; ?>">
                <select name="update_status">
                    <option disabled selected><?php echo $fetch_service['status']; ?></option>
                    <option value="completed">Completed</option>
                    <option value="pending">Pending</option>
                </select>
                <input type="submit" name="update_payment" value="Update Status" class="option-btn">
                <a href="admin_services.php?delete=<?php echo $fetch_service['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this service booking?');">Delete</a>
            </form>
        </div>
        <?php
            }
        } else {
            echo '<p class="empty">No service bookings yet!</p>';
        }
        ?>
    </div>
</section>

</body>
</html>
