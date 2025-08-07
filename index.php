<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Status Website Publik</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-green-700">🔍 Monitoring Status Website</h1>
      <a href="login.php" class="text-sm bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Login Admin</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
      <table class="min-w-full table-auto">
        <thead class="bg-gray-100">
          <tr class="text-left text-gray-700 uppercase text-sm tracking-wider">
            <th class="px-4 py-3">Website</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Response Time</th>
            <th class="px-4 py-3">Last Checked</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php
          $result = $conn->query("SELECT * FROM websites");
          while ($row = $result->fetch_assoc()):
          ?>
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3"><?= htmlspecialchars($row['url']) ?></td>
            <td class="px-4 py-3 font-semibold <?= $row['status'] == 'Online' ? 'text-green-600' : 'text-red-600' ?>">
              <?= $row['status'] ?>
            </td>
            <td class="px-4 py-3"><?= $row['response_time'] ?> ms</td>
            <td class="px-4 py-3"><?= $row['last_checked'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <p class="text-center text-xs text-gray-500 mt-6">© <?= date('Y') ?> Monitoring Web by Art.Devata</p>
  </div>
</body>
</html>
