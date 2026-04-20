<?php
include 'config.php';

$error = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$conn) {
  $error = 'Database connection failed.';
}

if ($conn && isset($_POST['update'])) {
  $id = (int)$_POST['id'];
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $city = trim($_POST['city']);

  if ($name === '' || $email === '' || $city === '') {
    $error = 'All fields are required.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Invalid email format.';
  } else {
    $stmt = mysqli_prepare($conn, 'UPDATE users SET name=?, email=?, city=? WHERE id=?');
    mysqli_stmt_bind_param($stmt, 'sssi', $name, $email, $city, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: index.php');
    exit;
  }
}

$data = ['id' => $id, 'name' => '', 'email' => '', 'city' => ''];
if ($conn && $id > 0) {
  $stmt = mysqli_prepare($conn, 'SELECT id, name, email, city FROM users WHERE id=?');
  mysqli_stmt_bind_param($stmt, 'i', $id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_assoc($result);
  if ($row) {
    $data = $row;
  } else {
    $error = 'Record not found.';
  }
  mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update User</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="wrap">
    <section class="panel form-panel">
      <h1>Update User</h1>
      <?php if ($error !== ''): ?><p class="error"><?= esc($error) ?></p><?php endif; ?>
      <form method="POST" class="form-grid">
        <input type="hidden" name="id" value="<?= esc($data['id']) ?>" />
        <input type="text" name="name" value="<?= esc($data['name']) ?>" required />
        <input type="email" name="email" value="<?= esc($data['email']) ?>" required />
        <input type="text" name="city" value="<?= esc($data['city']) ?>" required />
        <button class="btn edit" type="submit" name="update">Update</button>
        <a class="btn" href="index.php">Back</a>
      </form>
    </section>
  </main>
</body>
</html>
