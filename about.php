<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>about us</h3>
    <p> <a href="home.php">home</a> / about </p>
</section>

<section class="about">

    <div class="flex">

        <div class="image">
            <img src="images/about-img-1.png" alt="">
        </div>

        <div class="content">
            <h3>why choose us?</h3>
            <p>We specialize in crafting innovative, user-friendly tourism software tailored to your needs. With seamless integration, intuitive design, and 24/7 support, our solutions enhance customer experiences and streamline your operations. Choose us for expertise, reliability, and a commitment to driving your success in the travel.</p>
            <a href="shop.php" class="btn">book now</a>
        </div>

    </div>

    <div class="flex">

        <div class="content">
            <h3>what we provide?</h3>
            <p>Seamless booking systems, smart customer management, and real-time analytics—all in one powerful platform. We simplify your operations, enhance your customer experience, and help your tourism business thrive effortlessly!</p>
            <a href="contact.php" class="btn">contact us</a>
        </div>

        <div class="image">
            <img src="images/about_image1.jpg" alt="">
        </div>

    </div>

    <div class="flex">

        <div class="image">
            <img src="images/about_image2.jpg" alt="">
        </div>

        <div class="content">
            <h3>who we are?</h3>
            <p>We are passionate tech innovators dedicated to empowering tourism businesses with cutting-edge software solutions. Our mission is to simplify operations, enhance customer experiences, and drive growth for travel service providers in our beloved state of Maharashtra!</p>
            <a href="#reviews" class="btn">clients reviews</a>
        </div>

    </div>

</section>

<section class="reviews" id="reviews">

    <h1 class="title">client's reviews</h1>

    <div class="box-container">

        <div class="box">
            <img src="images/pic-1.png" alt="">
            <p><b>"Truly Hassle-Free!"</b>
"The Konkan Coastal package was a dream come true! From booking to execution, everything was handled professionally. A must-try for travel enthusiasts." </p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>Rahul S., Pune</h3>
        </div>

        <div class="box">
            <img src="images/pic-2.png" alt="">
            <p><b>"Amazing Experience!"</b>
"We booked the Maharashtra Wildlife Safari package, and it was unforgettable! The entire process was seamless, and the service was excellent. Can't wait to explore more!".</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>Priya K., Mumbai</h3>
        </div>

        <div class="box">
            <img src="images/pic-3.png" alt="">
            <p><b>"Exceptional Service!"</b>
"The hill station getaway to Mahabaleshwar was perfect! The accommodations and travel arrangements were top-notch. This website is now my go-to for Maharashtra trips."</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>Amit J., Nagpur</h3>
        </div>

        <div class="box">
            <img src="images/pic-4.png" alt="">
            <p>"
"We loved the Aurangabad Heritage tour! The itinerary was well-planned, and the team ensured we had a comfortable and enriching experience. Highly recommended!" <b>Great Value for Money!"</b></p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>Sneha P., Nashik</h3>
        </div>

        <div class="box">
            <img src="images/pic-5.png" alt="">
            <p><b>"A Breathtaking Coastal Getaway!"</b>
"We booked the Konkan Beach Tour, and it was an absolute delight! Pristine beaches, delicious seafood, and mesmerizing sunsets made it a trip to remember. The arrangements were flawless. Highly recommended!"</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>Jaydeep deokar.,Konkan</h3>
        </div>


    </div>

</section>





<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>