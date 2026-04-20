<?php
session_start();
$_SESSION['user'] = "Admin";
echo "Session User: " . $_SESSION['user'];
?>
