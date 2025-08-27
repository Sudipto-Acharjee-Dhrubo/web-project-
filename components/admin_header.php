<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <section class="flex">


      <nav class="navbar">
         <a href="dashboard.php">Home</a>
         <a href="products.php">products</a>
         <a href="placed_orders.php">orders</a>
         <a href="users_accounts.php">users</a>
         <a href="messages.php">messages</a>
         <a href="bookings.php">bookings</a>
      </nav>

   </section>

</header>