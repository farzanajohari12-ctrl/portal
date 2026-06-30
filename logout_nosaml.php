<?php
session_start();
$_SESSION = array();
session_destroy();

// Instead of a header() redirect, use this JS to kill the history trail
echo "<script>
    window.location.replace('login_nosaml');
</script>";
exit;
?>