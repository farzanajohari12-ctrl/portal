<?php

	// Connect to database
	include  "database/db.php";

	// Get user_id and status from the URL parameters
	$user_id=$_GET['id'];
	$status = $_GET['status'];

	// Check the value of status and update accordingly
	if($status == "1"){
		$sql="UPDATE `user` SET
		`status`='$status', user_status='Active' WHERE id='$user_id'";

		mysqli_query($link,$sql);
	}else if($status == "0"){
		$sql="UPDATE `user` SET
		`status`='$status', user_status='Inactive' WHERE id='$user_id'";

		mysqli_query($link,$sql);
	}
	
	// Redirect to the user.php page after the update
	header('location: user.php');
?>
