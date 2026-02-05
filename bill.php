<?php
session_start();
@include 'config.php';

// Ensure required details are selected
if (!isset($_SESSION['selected_place']) || !isset($_SESSION['travel_date']) || !isset($_POST['hotel']) || !isset($_POST['transport']) || !isset($_POST['people'])) {
    echo "Incomplete booking details. Please go back and select all options.";
    exit;
}

// Retrieve session variables
$selected_place = $_SESSION['selected_place'];
$travel_date = $_SESSION['travel_date']; 

// Retrieve and separate hotel & transport details
list($hotel, $hotel_price) = explode(",", $_POST['hotel']);
list($transport, $transport_price) = explode(",", $_POST['transport']);
$people = intval($_POST['people']); // Get number of people (integer)

// Calculate total cost including number of people
$total_price = ($hotel_price + $transport_price) * $people;

// Store total price in session (to be added to cart later)
$_SESSION['total_price'] = $total_price;
$_SESSION['selected_hotel'] = $hotel;
$_SESSION['selected_transport'] = $transport;
$_SESSION['people'] = $people;

$user_id = $_SESSION['user_id'] ?? 0;

// Insert service booking details
mysqli_query($conn, "INSERT INTO services (user_id, destination, selected_services, journey_date, total_bill, status) 
VALUES ('$user_id', '$selected_place', 'Hotel: $hotel, Transport: $transport', '$travel_date', '$total_price', 'pending')") 
or die('Query Failed');

?>

<?php @include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Summary</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            text-align: center;
        }
        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        button {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            background-color: #D2302C;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }
        button:hover {
            background-color: #A1201F;
        }
    </style>
</head>
<body>

    <h2 style="font-size:30px;">Bill Summary</h2>
    <div class="container">
        <table>
            <tr><th>Place</th><td><?php echo $selected_place; ?></td></tr>
            <tr><th>Journey Date</th><td><?php echo $travel_date; ?></td></tr>
            <tr><th>Hotel</th><td><?php echo $hotel; ?></td></tr>
            <tr><th>Transport</th><td><?php echo $transport; ?></td></tr>
            <tr><th>Number of People</th><td><?php echo $people; ?></td></tr>
            <tr><th>Total Cost</th><td>₹<?php echo number_format($total_price, 2); ?></td></tr>
        </table>

        <!-- Proceed Button (Redirects to Cart) -->
        <a href="cart.php"><button>Proceed</button></a>
    </div>

</body>
</html>
