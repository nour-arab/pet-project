<?php
require_once 'connection.php';
$reservation_id=$_GET['reservation_id'];
$owner_id=$_GET['owner_id'];
$pet_id=$_GET['pet_id'];
$query2="DELETE FROM reservations where reservation_id=$reservation_id";
$query3="DELETE FROM owners where owner_id=$owner_id";
$query4="DELETE FROM pets where pet_id=$pet_id";
$result2= mysqli_query($conn, $query2);
$result4= mysqli_query($conn, $query4);
$result3= mysqli_query($conn, $query3);
//echo $result2;
header("location:admin_dashboard.php");

?>