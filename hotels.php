<?php
session_start();
$host = "localhost";
$user = "root";
$password = "";
$database = "shop_db";

// Database connection
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure place and travel date are selected
if (!isset($_SESSION['selected_place']) || !isset($_SESSION['travel_date'])) {
    echo "Please select a destination and travel date first.";
    exit;
}

$selected_place = $_SESSION['selected_place'];
$travel_date = $_SESSION['travel_date']; // Retrieve stored travel date

@include 'header.php';

// Define hotels for each place
$hotels = [
    "Konkan" => [
        "Konkan Beach Resort,800" => "Konkan Beach Resort (₹800)",
        "Sea Breeze Stay,750" => "Sea Breeze Stay (₹750)",
        "Coastal Inn,700" => "Coastal Inn (₹700)"
    ],
    "Mumbai" => [
        "Mumbai Metro Inn,900" => "Mumbai Metro Inn (₹900)",
        "City View Hotel,850" => "City View Hotel (₹850)",
        "Marine Drive Stay,800" => "Marine Drive Stay (₹800)"
    ],
    "Nashik" => [
        "Nashik Vineyard Lodge,950" => "Nashik Vineyard Lodge (₹950)",
        "Holy City Inn,850" => "Holy City Inn (₹850)",
        "Godavari View Stay,800" => "Godavari View Stay (₹800)"
    ],
    "Nagpur" => [
        "Orange City Hotel,900" => "Orange City Hotel (₹900)",
        "Nagpur Comfort Inn,850" => "Nagpur Comfort Inn (₹850)",
        "Vidarbha Stay,800" => "Vidarbha Stay (₹800)"
    ],
    "Pune" => [
        "Pune Hills Lodge,950" => "Pune Hills Lodge (₹950)",
        "Deccan Comfort Stay,900" => "Deccan Comfort Stay (₹900)",
        "Shivaji Nagar Inn,850" => "Shivaji Nagar Inn (₹850)"
    ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Hotel & Transport</title>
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
        select, input, button {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background-color: #D2302C;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }
        button:hover {
            background-color: #A1201F;
        }
        .total-amount {
            font-size: 22px;
            font-weight: bold;
            color: #D2302C;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <br><br><br><br><br>
    <h1 style="font-size:30px;">Select Hotel & Transport</h1>
    <br>
    <h3>Destination: <span style="color:#D2302C;"><?php echo $selected_place; ?></span></h3>
    <h3>Journey Date: <span style="color:#D2302C;"><?php echo $travel_date; ?></span></h3>
    <br><br>

    <div class="container">
        <form action="bill.php" method="POST" id="serviceForm">
            <label for="hotel" style="font-size:20px;"><strong>Select a Hotel:</strong></label><br><br>
            <select name="hotel" id="hotel" required onchange="calculateTotal()">
                <option value="" disabled selected>-- Select --</option>
                <?php
                // Display hotels based on selected place
                if (isset($hotels[$selected_place])) {
                    foreach ($hotels[$selected_place] as $value => $label) {
                        echo "<option value='$value'>$label</option>";
                    }
                } else {
                    echo "<option value='' disabled>No hotels available</option>";
                }
                ?>
            </select><br><br>

            <label for="transport" style="font-size:20px;"><strong>Select Transport Mode:</strong></label><br><br>
            <select name="transport" id="transport" required onchange="calculateTotal()">
                <option value="" disabled selected>-- Select --</option>
                
                <option value="Car,1000">Car (₹1000)</option>
            </select><br><br>

            <label for="people" style="font-size:20px;"><strong>Number of People:</strong></label><br><br>
            <input type="number" name="people" id="people" min="1" value="1" required oninput="calculateTotal()"><br><br>

            <!-- Total Amount Display -->
            <div class="total-amount">
                Total Cost: ₹<span id="totalCost">0</span>
            </div>

            <!-- Hidden Input for Total Cost -->
            <input type="hidden" name="total_price" id="total_price">

            <button type="submit">Proceed to Bill</button>
        </form>
    </div>

<script>
    function calculateTotal() {
        let hotel = document.getElementById("hotel").value.split(",")[1] || 0;
        let transport = document.getElementById("transport").value.split(",")[1] || 0;
        let people = document.getElementById("people").value || 1;

        let totalCost = (parseInt(hotel) + parseInt(transport)) * parseInt(people);
        document.getElementById("totalCost").innerText = totalCost;
        document.getElementById("total_price").value = totalCost;
    }
</script>

</body>
</html>

<?php @include 'footer.php'; ?>
