<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:login_form.php');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>admin panel</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style1.css">
   <?php include 'header.php'; ?>

</head>
<body>
    
<section class="display-product-table">

   <table>

      <thead>
         <th>Number of Users</th>
         <th>Number of Orders</th>
         <th>Total Revenue</th>
        
      </thead>

      <tbody>
         
<?php
      
      $select_rows = mysqli_query($conn, "SELECT * FROM `users` WHERE role = 'user'") or die('query failed');
      $row_count = mysqli_num_rows($select_rows);

      $select_rows1 = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
      $row_count1 = mysqli_num_rows($select_rows1);

      $totalrev = mysqli_query($conn, "SELECT SUM(total_price) as total_sum FROM `orders`") or die('query failed');
      $row = mysqli_fetch_assoc($totalrev);
      $total_revenue = $row['total_sum'];

      ?>
         <tr>
            <td><?php echo $row_count; ?></td>
            <td><?php echo $row_count1; ?></td>
            <td>$<?php echo $total_revenue; ?>/-</td>
           
         </tr>

         
      </tbody>
   </table>

</section>
        </body>