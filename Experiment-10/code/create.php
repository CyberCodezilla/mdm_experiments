<?php
include 'config.php';

$error = '';

if (!$conn) {
  $error = 'Database connection failed.';
} elseif (isset($_POST['save'])) {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $city = trim($_POST['city']);

  if ($name === '' || $email === '' || $city === '') {
    $error = 'All fields are required.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Invalid email format.';
  } else {
    $stmt = mysqli_prepare($conn, 'INSERT INTO users(name, email, city) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $city);
    if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_close($stmt);
      header('Location: index.php');
      exit;
    }
    $error = 'Could not save record. Email may already exist.';
    mysqli_stmt_close($stmt);
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add User</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="wrap">
    <section class="panel form-panel">
      <h1>Add User</h1>
      <?php if ($error !== ''): ?><p class="error"><?= esc($error) ?></p><?php endif; ?>
      <form method="POST" class="form-grid">
        <input type="text" name="name" placeholder="Name" required />
        <input type="email" name="email" placeholder="Email" required />
        <input type="text" name="city" placeholder="City" required />
        <button class="btn add" type="submit" name="save">Save</button>
        <a class="btn" href="index.php">Back</a>
      </form>
    </section>
  </main>
</body>
</html>
