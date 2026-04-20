<?php
$host = "localhost";
$user = "root";
$pass = getenv("MDM_DB_PASS") ?: "";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error . PHP_EOL);
}

$conn->query("CREATE DATABASE IF NOT EXISTS userdb");
$conn->select_db("userdb");

$conn->query("CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
)");

$seed = [
  ["Sahil Rane", "sahil@example.com", "demo123"],
  ["Aditi Sharma", "aditi@example.com", "demo123"],
  ["Rohan Patil", "rohan@example.com", "demo123"]
];

$stmt = $conn->prepare("INSERT IGNORE INTO users (name, email, password) VALUES (?, ?, ?)");
foreach ($seed as $row) {
  $stmt->bind_param("sss", $row[0], $row[1], $row[2]);
  $stmt->execute();
}

$result = $conn->query("SELECT id, name, email FROM users ORDER BY id");
echo "Experiment 6 DB setup completed." . PHP_EOL;
while ($r = $result->fetch_assoc()) {
  echo $r["id"] . " | " . $r["name"] . " | " . $r["email"] . PHP_EOL;
}

$stmt->close();
$conn->close();
