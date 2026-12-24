<?php
include"../database.php";
if(!isset($_SESSION)){
if (session_status() === PHP_SESSION_NONE) { session_start(); }
}
if(isset($_SESSION['admin_login'])){
$_SESSION['admin_login'];
} else{
header("location: ../index.php");
}
?>


<!-- delete btn capture id -->
<?php 

if (isset($_REQUEST['delete-btn'])) {
	
$sql = "DELETE FROM course_tb WHERE course_id = {$_REQUEST['id']}";
$result = mysqli_query($conn,$sql) or die("connection_aborted");

if ($result == TRUE) {
  header("location: courses.php");
}else{
   echo "Failed to Delete";
}

}

 ?>