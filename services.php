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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['selected_place'] = $_POST['place']; // Store selected place in session
    $_SESSION['travel_date'] = $_POST['travel_date']; // Store selected date in session
    header("Location: hotels.php"); // Redirect to hotels selection
    exit();
}

@include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Your Destination</title>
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
    </style>
</head>
<body>

    <br><br><br><br><br>
    <h1 style="font-size:30px;">Select Your Destination</h1>
    <br><br>

    <div class="container">
        <form action="" method="POST">
            <label for="place" style="font-size:20px;"><strong>Choose a Place:</strong></label><br><br>
            <select name="place" id="place" required>
                <option value="" disabled selected>-- Select --</option>
                <option value="Konkan">Konkan</option>
                <option value="Pune">Pune</option>
                <option value="Nashik">Nashik</option>
                <option value="Mumbai">Mumbai</option>
            </select><br><br>

            <label for="travel_date" style="font-size:20px;"><strong>Select Travel Date:</strong></label><br><br>
            <input type="date" name="travel_date" id="travel_date" required><br><br>

            <button type="submit">Next</button>
        </form>
    </div>

</body>
</html>

<?php @include 'footer.php'; ?>
