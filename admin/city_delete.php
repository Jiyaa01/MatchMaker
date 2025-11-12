<?php
	include_once 'connection.php';
	if(!isset($_SESSION["Email"]))
	{
		header('location:index.php');
	}
	$del="delete from city_tbl where city_id='".$_GET['city_id']."'";
	mysqli_query($conn,$del);
	header('location:city_list.php');
?>