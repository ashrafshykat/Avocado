<header class="header">

<style>

.search-bar input[type="text"] {
    padding: 10px;
    border-radius: 20px;
    border: 1px solid #ccc;
    font-size: 10px;
}
</style>



   <div class="flex">



      <a href="Homepage.php" class="logo">Avocado</a>


       <!-- Add the search bar here -->
       <div class="search-bar">
            <input type="text" id="searchInput" onkeyup="searchProduct()" placeholder="Search by Product Name" class="rounded-pill">
        </div>



      <nav class="navbar">

         <a href="products.php">Product List</a>

         <a href="logout.php">Logout</a>

      </nav>



      <?php

      

      $select_rows = mysqli_query($conn, "SELECT * FROM `cart`") or die('query failed');

      $row_count = mysqli_num_rows($select_rows);



      ?>



      <a href="cart.php" class="cart">Cart <span><?php echo $row_count; ?></span> </a>



      <div id="menu-btn" class="fas fa-bars"></div>



   </div>


   <!-- Add this code at the end of userheader.php, before closing the body tag -->

<script>
    function searchProduct() {
        var input, filter, products, product, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        products = document.getElementsByClassName("box");

        for (i = 0; i < products.length; i++) {
            product = products[i];
            txtValue = product.getElementsByTagName("h3")[0].innerText || product.getElementsByTagName("h3")[0].textContent;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                product.style.display = "";
            } else {
                product.style.display = "none";
            }
        }
    }
</script>




</header>