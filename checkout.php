<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:login.php');
}

// Handle booking confirmation after QR code scan
if (isset($_SESSION['booking_details']) && isset($_POST['confirm_booking'])) {
    $booking_details = $_SESSION['booking_details'];

    $name = mysqli_real_escape_string($conn, $booking_details['name']);
    $number = mysqli_real_escape_string($conn, $booking_details['number']);
    $email = mysqli_real_escape_string($conn, $booking_details['email']);
    $method = mysqli_real_escape_string($conn, $booking_details['method']);
    $journey_date = mysqli_real_escape_string($conn, $booking_details['journey_date']);
    $address = mysqli_real_escape_string($conn, 'Flat No. ' . $booking_details['flat'] . ', ' . $booking_details['street'] . ', ' . $booking_details['city'] . ', ' . $booking_details['state'] . ', ' . $booking_details['country'] . ' - ' . $booking_details['pin_code']);
    $placed_on = date('Y-m-d');

    // Fetch cart items
    $cart_total = 0;
    $cart_packages = [];
    $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('Query Failed');

    if (mysqli_num_rows($cart_query) > 0) {
        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $cart_packages[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ') ';
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total += $sub_total;
        }
    }

    $total_packages = implode(', ', $cart_packages);

    if ($cart_total == 0) {
        $message[] = 'Your cart is empty!';
    } else {
        // Insert into bookings table
        $insert_booking = mysqli_query($conn, "INSERT INTO bookings (user_id, name, number, email, method, journey_date, address, total_packages, total_price, placed_on, payment_status) 
            VALUES ('$user_id', '$name', '$number', '$email', '$method', '$journey_date', '$address', '$total_packages', '$cart_total', '$placed_on', 'pending')") or die('Query Failed');

        if ($insert_booking) {
            // Remove booked items from cart
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'") or die('Query Failed');

            $_SESSION['success_message'] = "Booking placed successfully!";
            unset($_SESSION['booking_details']); // Clear session booking details
            header('location: bookings.php'); // Redirect to booked packages page
            exit();
        }
    }
}

// Store booking details in session and show QR
if (isset($_POST['booking'])) {
    $_SESSION['booking_details'] = $_POST;
    $showQR = true; // Flag to trigger QR display
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .qr-container {
            display: none;
            text-align: center;
            margin-top: 20px;
        }
        .booking-success {
            display: none;
            text-align: center;
            color: green;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
    <script>
        function showQRScanner() {
            document.getElementById("qr-container").style.display = "block";
            document.getElementById("booking-form").style.display = "none";

            setTimeout(function () {
                document.getElementById("qr-container").style.display = "none";
                document.getElementById("booking-success").style.display = "block";

                setTimeout(() => {
                    document.getElementById("confirm-booking-form").submit(); // Submit booking after QR scan
                }, 3000);
            }, 10000); // 10 seconds delay
        }

        <?php if(isset($showQR)) echo "window.onload = showQRScanner;"; ?>
    </script>
</head>
<body>

<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Checkout Booking</h3>
    <p><a href="home.php">Home</a> / Checkout</p>
</section>

<section class="checkout">
    <form id="booking-form" method="POST">
        <h3>Place Your Booking</h3>

        <div class="flex">
            <div class="inputBox">
                <span>Your Name :</span>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="inputBox">
                <span>Your Mobile Number :</span>
                <input type="number" name="number" min="0" placeholder="Enter your number" required>
            </div>
            <div class="inputBox">
                <span>Your Email :</span>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="inputBox">
                <span>Payment Method :</span>
                <select name="method" required>
                    <option value="Paytm">Paytm</option>
                    <option value="PhonePe">PhonePe</option>
                </select>
            </div>
            <div class="inputBox">
                <span>Journey Start Date :</span>
                <input type="date" name="journey_date" required>
            </div>
            <div class="inputBox">
                <span>Address Line 01 (Flat No.):</span>
                <input type="text" name="flat" placeholder="E.g. Flat No." required>
            </div>
            <div class="inputBox">
                <span>Address Line 02 (Street Name):</span>
                <input type="text" name="street" placeholder="E.g. Street Name" required>
            </div>
            <div class="inputBox">
                <span>City :</span>
                <input type="text" name="city" placeholder="E.g. Mumbai" required>
            </div>
            <div class="inputBox">
                <span>State :</span>
                <input type="text" name="state" placeholder="E.g. Maharashtra" required>
            </div>
            <div class="inputBox">
                <span>Country :</span>
                <input type="text" name="country" placeholder="E.g. India" required>
            </div>
            <div class="inputBox">
                <span>Pin Code :</span>
                <input type="number" min="0" name="pin_code" placeholder="E.g. 123456" required>
            </div>
        </div>

        <input type="submit" name="booking" value="Book Now" class="btn">
    </form>

    <!-- QR Code Container -->
    <div id="qr-container" class="qr-container">
        <h3>Scan the QR Code to Complete Payment</h3>
        <img src="images/QRcode.jpg" alt="QR Code" width="200">
        <p>Processing payment... Please wait.</p>
    </div>

    <!-- Booking Successful Message -->
    <div id="booking-success" class="booking-success">
        <p>🎉 Booking Successful! 🎉</p>
        <p></p>
    </div>

    <form id="confirm-booking-form" method="POST">
        <input type="hidden" name="confirm_booking" value="1">
    </form>
</section>

<?php @include 'footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>