<?php
    $ldapconn = ldap_connect("10.10.10.51");

    if ($ldapconn) {
        echo "LDAP connection successful";
        ldap_close($ldapconn);
    } else {
        echo "LDAP connection failed";
    }
?>
