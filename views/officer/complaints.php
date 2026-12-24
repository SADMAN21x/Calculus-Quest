<?php require __DIR__ . "/../header.php"; ?>
<h2>Complaints</h2>
<table>
  <thead><tr><th>#</th><th>Student</th><th>Issue</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($complaints as $c): ?>
      <tr>
        <td>C-<?= (int) $c["id"] ?></td>
        <td><?= e($c["student"] ?? "Deleted user") ?></td>
        <td><?= e($c["body"]) ?></td>
        <td>
          <form method="post" action="<?= e(url("officer/doStatus")) ?>" class="inline">
            <?= csrf_field() ?><input type="hidden" name="complaint_id" value="<?= (int) $c["id"] ?>">
            <select name="status" onchange="this.form.submit()">
              <?php foreach ($statuses as $s): ?>
                <option value="<?= e($s) ?>"<?= $s === $c["status"] ? " selected" : "" ?>><?= e($s) ?></option>
              <?php endforeach; ?>
            </select>
            <noscript><button type="submit" class="light">Save</button></noscript>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
