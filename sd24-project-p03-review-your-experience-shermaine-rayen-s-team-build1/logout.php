<?php
session_start();
 

$_SESSION = array();
 
//destroy the session
session_destroy();
 
//redirect to login page
header("Location: index.php");
exit;
?>