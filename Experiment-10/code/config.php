<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

$_SESSION['role'] = 'Admin';

if (isset($_COOKIE['last_visit'])) {
  $lastVisit = $_COOKIE['last_visit'];
} else {
  $lastVisit = 'First visit';
}
setcookie('last_visit', date('Y-m-d H:i:s'), time() + 3600);

if (!isset($_COOKIE['project_user'])) {
  setcookie('project_user', 'Sahil', time() + 3600);
}

$dbName = 'mini_project_db';

$hostCandidates = ['127.0.0.1', 'localhost'];
$portCandidates = [3307, 3306];
$userCandidates = ['root', 'Sahil'];
$passwordCandidates = [];
$envPass = getenv('MDM_DB_PASS');
if ($envPass !== false) {
  $passwordCandidates[] = $envPass;
}
$passwordCandidates[] = 'S@hilR@ne16';
$passwordCandidates[] = '';

$conn = false;
foreach ($hostCandidates as $dbHost) {
  foreach ($portCandidates as $dbPort) {
    foreach ($userCandidates as $dbUser) {
      foreach ($passwordCandidates as $candidate) {
        $conn = @mysqli_connect($dbHost, $dbUser, $candidate, $dbName, $dbPort);
        if ($conn) {
          break 4;
        }
      }
    }
  }
}

function esc($value) {
  return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
