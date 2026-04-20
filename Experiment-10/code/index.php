<?php
include 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$rows = [];
$dbError = '';

if (!$conn) {
  $dbError = 'Database connection failed. Import schema.sql and verify MDM_DB_PASS if required.';
} else {
  if ($search !== '') {
    $stmt = mysqli_prepare($conn, 'SELECT id, name, email, city FROM users WHERE name LIKE ? OR email LIKE ? OR city LIKE ? ORDER BY id DESC');
    $like = '%' . $search . '%';
    mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($r = mysqli_fetch_assoc($result)) {
      $rows[] = $r;
    }
    mysqli_stmt_close($stmt);
  } else {
    $result = mysqli_query($conn, 'SELECT id, name, email, city FROM users ORDER BY id DESC');
    while ($r = mysqli_fetch_assoc($result)) {
      $rows[] = $r;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Experiment 10 Mini Project</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="wrap">
    <section class="panel">
      <div class="top-row">
        <h1>Mini Project Dashboard</h1>
        <a class="btn add" href="create.php">+ Add User</a>
      </div>

      <p class="meta">Cookie user: <?= esc($_COOKIE['project_user'] ?? 'Guest') ?> | Session role: <?= esc($_SESSION['role']) ?> | Last visit: <?= esc($lastVisit) ?></p>

      <form method="GET" class="search-row">
        <input type="text" name="search" placeholder="Search by name, email, city" value="<?= esc($search) ?>" />
        <button type="submit">Search</button>
      </form>

      <?php if ($dbError !== ''): ?>
        <p class="error"><?= esc($dbError) ?></p>
      <?php endif; ?>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>City</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($rows) === 0): ?>
            <tr>
              <td colspan="5">No users found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><?= esc($row['id']) ?></td>
                <td><?= esc($row['name']) ?></td>
                <td><?= esc($row['email']) ?></td>
                <td><?= esc($row['city']) ?></td>
                <td>
                  <a class="btn edit" href="update.php?id=<?= esc($row['id']) ?>">Edit</a>
                  <a class="btn delete" href="delete.php?id=<?= esc($row['id']) ?>" onclick="return confirm('Delete this record?');">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </section>

    <section class="panel api-panel">
      <h2>Public API Integration</h2>
      <p class="meta">Fetch random user info from public API using Fetch/AJAX.</p>
      <button id="apiBtn" class="btn api">Load API User</button>
      <div id="apiResult" class="api-result">Click button to fetch API data.</div>
    </section>
  </main>

  <script src="script.js"></script>
</body>
</html>
