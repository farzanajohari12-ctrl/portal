<?php

	// Connect to database
	include  "database/db.php";

	// Get user_id and status from the URL parameters
	$user_id=$_GET['id'];
	$status = $_GET['status'];

	// Update the status field in the user table
	$sql="UPDATE `user` SET
		`status`='$status' WHERE id='$user_id'";

	mysqli_query($link,$sql);

	// Redirect to the admin.php page after the update
	header('location: admin.php');
?>
