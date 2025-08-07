<?php
include 'db.php';
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Web Monitoring</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Monitoring Website</h1>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>

  <form action="add_website.php" method="POST" class="mb-4">
    <div class="input-group">
      <input type="url" name="url" class="form-control" placeholder="https://example.com" required>
      <button class="btn btn-primary">Tambah Website</button>
    </div>
  </form>

  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>Website</th>
        <th>Status</th>
        <th>Response Time (ms)</th>
        <th>Last Checked</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM websites");
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= htmlspecialchars($row['url']) ?></td>
        <td class="<?= $row['status'] == 'Online' ? 'text-success' : 'text-danger' ?>">
          <?= $row['status'] ?>
        </td>
        <td><?= $row['response_time'] ?> ms</td>
        <td><?= $row['last_checked'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>