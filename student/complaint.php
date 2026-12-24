<?php require __DIR__ . "/../header.php"; ?>
<h2>Submit a complaint</h2>
<div class="card">
  <form method="post" action="<?= e(url("student/doComplaint")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="complaintText">Describe the problem</label>
      <textarea id="complaintText" name="complaintText" rows="3" class="<?= (isset($errors["complaintText"]) ? "errorBorder" : "") ?>" data-rule="text:Complaint:10:200"><?= e($old["complaintText"] ?? "") ?></textarea>
      <span class="error"><?= e($errors["complaintText"] ?? "") ?></span>
    </div>
    <button type="submit">Submit complaint</button>
  </form>
</div>

<table>
  <thead><tr><th>#</th><th>Issue</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($complaints as $c): ?>
      <tr><td>C-<?= (int) $c["id"] ?></td><td><?= e($c["body"]) ?></td><td><?= e($c["status"]) ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
