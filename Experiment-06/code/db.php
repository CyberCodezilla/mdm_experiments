<?php
$dbPass = getenv("MDM_DB_PASS") ?: "";
$conn = mysqli_connect("localhost", "root", $dbPass, "userdb");
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>
