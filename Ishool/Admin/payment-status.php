<?php
  include"includes/header.php";
  if(!isset($_SESSION)){
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
 }
 if(isset($_SESSION['admin_login'])){
    $_SESSION['admin_login'];
 } else{
    header("location: ../index.php");
 }
?>

<div class="col-md-10">
    <h1>Payment</h1> 
</div>



<?php include"includes/footer.php";?>