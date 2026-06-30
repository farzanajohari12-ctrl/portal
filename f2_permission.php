<?php

	// Connect to database
	include  "database/db.php";

	// Get user_id and status from the URL parameters
	$user_id=$_GET['id'];
	$status = $_GET['status'];

	// Prepare SQL statement to update permission_f2 in the form_2 table
	$sql="UPDATE `form_2` SET
		`permission_f2`=$status WHERE user_id_f2='$user_id'";

	// Execute the SQL query
	mysqli_query($link,$sql);

	// Redirect to page
    echo "<script>window.location.href='asset_sign_off_form.php?user={$user_id}'</script>";

?>
