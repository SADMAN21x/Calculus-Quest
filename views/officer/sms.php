<?php require __DIR__ . "/../header.php"; ?>
<h2>Send results to parents via SMS</h2>
<table>
  <thead><tr><th>Student</th><th>Result</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($students as $s): ?>
      <tr class="sms-row">
        <td><?= e($s["name"]) ?></td>
        <td><?= (int) $s["done"] ?>/<?= $total ?> levels, <?= (int) $s["xp"] ?> XP</td>
        <td>
          <form method="post" action="<?= e(url("officer/doSms")) ?>" class="inline">
            <?= csrf_field() ?><input type="hidden" name="student_id" value="<?= (int) $s["id"] ?>">
            <input type="text" name="mobile" maxlength="11" placeholder="Parent mobile 01XXXXXXXXX" pattern="01[3-9][0-9]{8}" required>
            <button type="submit">Send SMS</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<small class="note">Demo only. No real SMS is sent.</small>
<?php require __DIR__ . "/../footer.php"; ?>
