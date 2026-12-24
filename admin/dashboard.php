<?php require __DIR__ . "/../header.php"; ?>
<div class="banner">
  <h2>Welcome, Admin!</h2>
  <p>Oversee the entire system.</p>
</div>
<div class="grid">
  <div class="card"><small>Total users</small><b class="stat"><?= $totalUsers ?></b></div>
  <div class="card"><small>Students</small><b class="stat"><?= $students ?></b></div>
  <div class="card"><small>Teachers</small><b class="stat"><?= $teachers ?></b></div>
  <div class="card"><small>Complaint officers</small><b class="stat"><?= $officers ?></b></div>
</div>
<h3>Recent activity</h3>
<table>
  <thead><tr><th>Time</th><th>User</th><th>Role</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach ($logs as $x): ?>
      <tr><td><?= e($x["created_at"]) ?></td><td><?= e($x["user_name"]) ?></td><td><?= e($x["role"]) ?></td><td><?= e($x["message"]) ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
