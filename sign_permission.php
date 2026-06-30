<?php

	// Connect to database
	include  "database/db.php";

	// Get user_id and status from the URL parameters
	$user_id=$_GET['id'];
	$status = $_GET['status'];

	// Update the permission field in the signature table
	$sql="UPDATE `signature` SET
		`permission`=$status WHERE user_id_s='$user_id'";

	mysqli_query($link,$sql);

	// Redirect to the specified page with the updated user_id
	// Using JavaScript for redirection
    echo "<script>window.location.href='asset_sign_off_agreement.php?user={$user_id}'</script>";
?>
