<?php
require 'vendor/autoload.php';
require_once 'database/db.php';
require_once 'define.php';

use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;


$issuer = 'https://selfcareportal.intralogyc.com';
$cid = 'c1c0bb28-15e1-48a2-8c80-718e4c8850a4';
$secret = 'EVLSczprULeGTzgIgU1F69BBHbCVnDuS134dZCAl';


try {
    $oidc = new OpenIDConnectClient(
                    'https://selfcareportal.intralogyc.com', // authorization_endpoint
		    'c1c0bb28-15e1-48a2-8c80-718e4c8850a4', // Client ID
		    'EVLSczprULeGTzgIgU1F69BBHbCVnDuS134dZCAl' // Client Secret
		);
 
    $oidc->setRedirectURL('https://portal.intralogyc.com/login.php'); // must be the same as you registered
    $oidc->addScope('openid code email profile'); //must be the same as you registered
    
    // remove this if in production mode
    $oidc->setVerifyHost(false);
    $oidc->setVerifyPeer(false);
	$oidc->addScope("user_name");

    $oidc->authenticate(); //call the main function of GLUU SSO login

    $_SESSION['id_token'] = $oidc->getIdToken(); // must be save for check session dan logout proccess
    $user = $oidc->requestUserInfo(); // this will return user information from GLUU SSO database
	//echo $_SESSION['id_token'];
	//echo "<pre>";
	//print_r($user);
	if(isset($_SESSION["id_token"]) || $_SESSION["id_token"] != ""){
		$username = $user->user_name;
		$sql_username ="SELECT * FROM user WHERE username='".$username."'";
		$res_username = mysqli_query($link, $sql_username);
		$row_username=mysqli_fetch_array($res_username);
		//print_r($row_username);
		//die;
		if($row_username["status"] == 1)
		{
		$_SESSION["loggedin"] = true;
		$_SESSION["id"] = $row_username["id"];
		$_SESSION["email"] = $row_username["email"];
		$_SESSION['username'] = $username;
		$_SESSION['form_userid'] = $row_username['form_userid'];
		echo "<script>window.location.href='index.php'</script>";
		}
		else
		{
		unset($_SESSION["id_token"]);
		echo "<script>window.location.href='logout.php'</script>";	
		}
	}
	
	//print_r($user);
} catch (OpenIDConnectClientException $e) {
    //echo $e->getMessage();
	echo "<script>window.location.href='index.php'</script>";
}