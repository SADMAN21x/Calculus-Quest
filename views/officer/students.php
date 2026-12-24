<?php require __DIR__ . "/../header.php"; ?>
<h2>Student profiles</h2>
<table>
  <thead><tr><th>Student</th><th>Email</th><th>Level</th><th>XP</th><th>Levels done</th><th>Streak</th></tr></thead>
  <tbody>
    <?php foreach ($students as $s): ?>
      <tr>
        <td><?= e($s["name"]) ?></td>
        <td><?= e($s["email"]) ?></td>
        <td><?= user_level((int) $s["xp"]) ?></td>
        <td><?= (int) $s["xp"] ?></td>
        <td><?= (int) $s["done"] ?>/<?= $total ?></td>
        <td><?= (int) $s["streak"] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
