<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['user_name'])){
   header('location:login_form.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AvocadoTech | Gadgets and More </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style1.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        h1 {
            font-size: xx-large;
        }
        p {
            font-size: larger;
        }
        .footer {
            background-color: #333;
            color: #fff;
            padding: 20px 0;
        }

        .logo11{

            display: flex;
            align-self: center;
            justify-self: center;
            margin-left: 250px;
        }
    </style>
</head>
<body>

<?php include 'homeheader.php'; ?>

<div class=" container  ">
<img src="logo.png" alt="logo" height="300px" width="550px" class="logo11">


</div>




<!-- Banner Section -->
<div class="text-center">
    <img src="banner.jpg" alt="Banner Image" style="width: 100%; max-width: 800px;">
    <h1 class=""><b>Best deals and authentic products!</b></h1>
    <h3 class=""><b>Your gateway to desired gadgets and much more</b></h3>
</div>

<br><br><br><br><br><br>

<!-- About Us Section -->
<div class="container">
    <div class="row">

    <div class="col-6">

    <img src="banner3.jpg" alt="Banner Image" style="width: 100%; max-width: 800px;">

    </div>

    <div class="col-6">

    <h1 class="text-center">About Us</h1>
<h3>AvocadoTech is a cutting-edge tech company at the forefront of innovation, dedicated to providing top-notch gadgets and accessories that seamlessly blend style and functionality. Specializing in a diverse range of products, AvocadoTech is your go-to destination for the latest in technology.</h3>

    </div>
    </div>
    


</div>

<br><br><br>

<!-- Footer Section -->
<div class="footer text-center">
    <p>&copy; 2024 AvocadoTech. All rights reserved.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
