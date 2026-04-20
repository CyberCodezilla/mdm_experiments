<?php
session_start();
$_SESSION['user'] = "Admin";
if(isset($_COOKIE['last_visit'])){
  $last = $_COOKIE['last_visit'];
} else {
  $last = "First Visit";
}
setcookie("last_visit", date("Y-m-d H:i:s"), time()+3600);
setcookie("username", "Student", time()+3600);
include "db.php";
// SEARCH FEATURE
if(isset($_GET['search'])){
  $search = $_GET['search'];
  $result = mysqli_query($conn, "SELECT * FROM users WHERE name LIKE '%$search%'");
} else {
  $result = mysqli_query($conn, "SELECT * FROM users");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Smart Dashboard</title>
<style>
body {
  font-family: 'Segoe UI';
  background: #121212;
  color: white;
  margin: 0;
  padding: 0;
}
/* MAIN CARD */
.card {
  background: #1e1e1e;
  padding: 20px;
  margin: 40px auto;
  width: 85%;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,255,200,0.2);
}
/* TOP BAR */
.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.top-bar h2 {
  margin: 0;
  color: #00ffc8;
}
/* BUTTONS */
.btn {
  padding: 8px 14px;
  border-radius: 20px;
  text-decoration: none;
  color: white;
}
.add { background: #00c853; font-weight: bold; }
.edit { background: #2979ff; }
.delete { background: #d50000; }
.btn:hover {
  opacity: 0.8;
}
/* INFO TEXT */
.info {
  margin-bottom: 15px;
  line-height: 1.6;
}
/* SEARCH */
.search-box {
  margin-bottom: 20px;
  text-align: center;
}
.search-box input {
  padding: 8px;
  width: 200px;
}
.search-box button {
  padding: 8px;
}
/* TABLE */
table {
  width: 100%;
  border-collapse: collapse;
}
th {
  background: #00c853;
  padding: 10px;
}
td {
  padding: 10px;
  border-bottom: 1px solid #333;
}
</style>
</head>
<body>
<div class="card">
<!-- TOP BAR -->
<div class="top-bar">
  <h2> Smart User Dashboard</h2>
  <a href="insert.php" class="btn add">+ Add User</a>
</div>
<!-- USER INFO -->
<div class="info">
<?php
echo " Welcome " . $_COOKIE['username'] . "<br>";
echo " Session " . $_SESSION['user'] . "<br>";
echo " Last Visit: " . $last . "<br>";
?>
</div>
<!-- SEARCH -->
<div class="search-box">
<form method="GET">
<input type="text" name="search" placeholder="Search name...">
<button>Search</button>
</form>
</div>
<!-- TABLE -->
<table>
<tr>
<th>Sr No</th>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php
$i = 1;
while($row = mysqli_fetch_assoc($result)){
?>
<tr style="background-color: <?= rand(0,1) ? '#1e1e1e' : '#2c2c2c'; ?>">
<td><?= $i++; ?></td>
<td><?= $row['id']; ?></td>
<td><?= $row['name']; ?></td>
<td><?= $row['email']; ?></td>
<td style="color:lime;">Active</td>
<td>
<a href="edit.php?id=<?= $row['id']; ?>" class="btn edit">Edit</a>
<a href="delete.php?id=<?= $row['id']; ?>" class="btn delete"
onclick="return confirm('Delete user?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
