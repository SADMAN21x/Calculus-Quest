<?php require __DIR__ . "/../header.php"; ?>
<h2>Tasks assigned by admin</h2>
<table>
  <thead><tr><th>Task</th><th>Assigned</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($tasks as $t): ?>
      <tr>
        <td><?= e($t["task_text"]) ?></td>
        <td><?= e($t["day"]) ?></td>
        <td><?= $t["status"] === "Done" ? "Done" : "Open" ?></td>
        <td>
          <?php if ($t["status"] !== "Done"): ?>
            <form method="post" action="<?= e(url("teacher/doComplete")) ?>" class="inline">
              <?= csrf_field() ?><input type="hidden" name="task_id" value="<?= (int) $t["id"] ?>">
              <button type="submit">Mark complete</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
