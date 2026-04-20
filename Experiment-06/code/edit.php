<?php
include "db.php";
$id = $_GET['id'];
if(isset($_POST['update'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
  header("Location: index.php");
}
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$id"));
?>
<style>
body {
  background: linear-gradient(to right, #a18cd1, #fbc2eb);
  text-align: center;
  font-family: Arial;
}
form {
  background: white;
  padding: 20px;
  margin: 80px auto;
  width: 300px;
  border-radius: 10px;
}
</style>
<form method="POST">
<h2>Edit User</h2>
<input type="text" name="name" value="<?= $data['name']; ?>"><br>
<input type="email" name="email" value="<?= $data['email']; ?>"><br>
<button name="update">Update</button>
</form>
