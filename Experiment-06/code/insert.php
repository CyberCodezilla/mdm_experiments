<?php
include "db.php";
if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  mysqli_query($conn, "INSERT INTO users(name,email,password)
  VALUES('$name','$email','$password')");
  header("Location: index.php");
}
?>
<style>
body {
  background: linear-gradient(to right, #ff758c, #ff7eb3);
  font-family: Arial;
  text-align: center;
}
form {
  background: white;
  padding: 25px;
  width: 300px;
  margin: 80px auto;
  border-radius: 10px;
}
input {
  width: 90%;
  padding: 10px;
  margin: 10px;
}
button {
  background: green;
  color: white;
  padding: 10px;
  border: none;
}
</style>
<form method="POST">
<h2>Add User</h2>
<input type="text" name="name" placeholder="Enter Name" required>
<input type="email" name="email" placeholder="Enter Email" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button name="submit">Add User</button>
</form>
