<?php
// Initialize the session
session_start();
// Unset all of the session variables
if(!isset($_SESSION))
{
	header("Location: login.php");
	exit;
}
// Destroy the session.
// Redirect to login page
require 'vendor/autoload.php';
use Jumbojett\OpenIDConnectClient;
use Jumbojett\OpenIDConnectClientException;
try {
	$redirect = 'https://portal.intralogyc.com/logout.php'; 
    if (isset($_SESSION['id_token'])) {
        $accessToken = $_SESSION['id_token'];
        session_destroy();

        $oidc = new OpenIDConnectClient(
            'https://selfcareportal.intralogyc.com/', // authorization_endpoint
		    'c1c0bb28-15e1-48a2-8c80-718e4c8850a4', // Client ID
		    'EVLSczprULeGTzgIgU1F69BBHbCVnDuS134dZCAl' // Client Secret
		);
	// remove this if in production mode
		$oidc->setVerifyHost(false);
		$oidc->setVerifyPeer(false);
        $oidc->signOut($accessToken, $redirect);
    }
	session_destroy();
    header("Location: login.php");
	exit;
} catch (OpenIDConnectClientException $e) {
    //echo $e->getMessage();
	echo "<script>window.location.href='index.php'</script>";
	exit;
}
?>