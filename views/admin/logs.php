<?php require __DIR__ . "/../header.php"; ?>
<h2>System logs</h2>
<p>Monitor teachers, complaint officers and all users.</p>
<table>
  <thead><tr><th>Time</th><th>User</th><th>Role</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach ($logs as $x): ?>
      <tr><td><?= e($x["created_at"]) ?></td><td><?= e($x["user_name"]) ?></td><td><?= e($x["role"]) ?></td><td><?= e($x["message"]) ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
