<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['add_package'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $price = mysqli_real_escape_string($conn, $_POST['price']);
   $details = mysqli_real_escape_string($conn, $_POST['details']);
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folter = 'uploaded_img/'.$image;

   $select_package_name = mysqli_query($conn, "SELECT name FROM `packages` WHERE name = '$name'") or die('query failed');

   if(mysqli_num_rows($select_package_name) > 0){
      $message[] = 'package name already exist!';
   }else{
      $insert_package = mysqli_query($conn, "INSERT INTO `packages`(name, details, price, image) VALUES('$name', '$details', '$price', '$image')") or die('query failed');

      if($insert_package){
         if($image_size > 2000000){
            $message[] = 'image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name, $image_folter);
            $message[] = 'package added successfully!';
         }
      }
   }

}

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $select_delete_image = mysqli_query($conn, "SELECT image FROM `packages` WHERE id = '$delete_id'") or die('query failed');
   $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);
   unlink('uploaded_img/'.$fetch_delete_image['image']);
   mysqli_query($conn, "DELETE FROM `packages` WHERE id = '$delete_id'") or die('query failed');
   mysqli_query($conn, "DELETE FROM `wishlist` WHERE pid = '$delete_id'") or die('query failed');
   mysqli_query($conn, "DELETE FROM `cart` WHERE pid = '$delete_id'") or die('query failed');
   header('location:admin_packages.php');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>packages</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="add-packages">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>add new package</h3>
      <input type="text" class="box" required placeholder="enter package name" name="name">
      <input type="number" min="0" class="box" required placeholder="enter package price" name="price">
      <textarea name="details" class="box" required placeholder="enter package details" cols="30" rows="10"></textarea>
      <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
      <input type="submit" value="add package" name="add_package" class="btn">
   </form>

</section>

<section class="show-packages">

   <div class="box-container">

      <?php
         $select_packages = mysqli_query($conn, "SELECT * FROM `packages`") or die('query failed');
         if(mysqli_num_rows($select_packages) > 0){
            while($fetch_packages = mysqli_fetch_assoc($select_packages)){
      ?>
      <div class="box">
         <div class="price">Rs.<?php echo $fetch_packages['price']; ?>/-</div>
         <img class="image" src="uploaded_img/<?php echo $fetch_packages['image']; ?>" alt="">
         <div class="name"><?php echo $fetch_packages['name']; ?></div>
         <div class="details"><?php echo $fetch_packages['details']; ?></div>
         <a href="admin_update_package.php?update=<?php echo $fetch_packages['id']; ?>" class="option-btn">update</a>
         <a href="admin_packages.php?delete=<?php echo $fetch_packages['id']; ?>" class="delete-btn" onclick="return confirm('delete this package?');">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no packages added yet!</p>';
      }
      ?>
   </div>
   

</section>

<script src="js/admin_script.js"></script>

</body>
</html>