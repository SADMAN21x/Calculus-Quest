<?php require __DIR__ . "/../header.php"; ?>
<h2>Assign daily task</h2>
<div class="card">
  <form method="post" action="<?= e(url("admin/doAssign")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="assignTeacher">Teacher</label>
      <select id="assignTeacher" name="assignTeacher" class="<?= (isset($errors["assignTeacher"]) ? "errorBorder" : "") ?>" data-rule="select:Please select a teacher.">
        <option value="">Select</option>
        <?php foreach ($teachers as $t): ?>
          <option value="<?= (int) $t["id"] ?>"<?= selected($old, "assignTeacher", (string) $t["id"]) ?>><?= e($t["name"]) ?></option>
        <?php endforeach; ?>
      </select>
      <span class="error"><?= e($errors["assignTeacher"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="assignText">Task</label>
      <input type="text" id="assignText" name="assignText" value="<?= e($old["assignText"] ?? "") ?>" class="<?= (isset($errors["assignText"]) ? "errorBorder" : "") ?>" data-rule="text:Task:5:100">
      <span class="error"><?= e($errors["assignText"] ?? "") ?></span>
    </div>
    <button type="submit">Assign task</button>
  </form>
</div>

<table>
  <thead><tr><th>Task</th><th>Teacher</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($tasks as $t): ?>
      <tr><td><?= e($t["task_text"]) ?></td><td><?= e($t["teacher"] ?? "Deleted user") ?></td><td><?= $t["status"] === "Done" ? "Done" : "Open" ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
