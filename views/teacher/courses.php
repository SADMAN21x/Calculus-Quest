<?php require __DIR__ . "/../header.php"; ?>
<h2>Courses</h2>

<?php if ($editTask): ?>
<div class="card">
  <h3>Edit task</h3>
  <form method="post" action="<?= e(url("teacher/doEditTask")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="task_id" value="<?= (int) $editTask["id"] ?>">
    <div class="form-group">
      <label for="editQ">Question</label>
      <input type="text" id="editQ" name="editQ" value="<?= e($old["editQ"] ?? "") ?>" class="<?= (isset($errors["editQ"]) ? "errorBorder" : "") ?>" data-rule="text:Question:5:100">
      <span class="error"><?= e($errors["editQ"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="editA">Accepted answers (separate with commas)</label>
      <input type="text" id="editA" name="editA" value="<?= e($old["editA"] ?? "") ?>" class="<?= (isset($errors["editA"]) ? "errorBorder" : "") ?>" data-rule="nonempty:Enter at least one answer.">
      <span class="error"><?= e($errors["editA"] ?? "") ?></span>
    </div>
    <div class="row">
      <button type="submit">Save task</button>
      <a href="<?= e(url("teacher/courses")) ?>"><button type="button" class="light">Cancel</button></a>
    </div>
  </form>
</div>
<?php endif; ?>

<div class="card">
  <form method="post" action="<?= e(url("teacher/doAddCourse")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="courseTitle">New course title</label>
      <input type="text" id="courseTitle" name="courseTitle" value="<?= e($old["courseTitle"] ?? "") ?>" class="<?= (isset($errors["courseTitle"]) ? "errorBorder" : "") ?>" data-rule="text:Title:3:40">
      <span class="error"><?= e($errors["courseTitle"] ?? "") ?></span>
    </div>
    <button type="submit">Add course</button>
  </form>
</div>

<?php foreach ($courses as $c): ?>
  <div class="card">
    <h3><?= e($c["title"]) ?> <span class="tag"><?= $c["is_published"] ? "Published" : "Draft" ?></span></h3>

    <div class="row">
      <form method="post" action="<?= e(url("teacher/doTogglePublish")) ?>" class="inline">
        <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int) $c["id"] ?>">
        <button type="submit" class="light"><?= $c["is_published"] ? "Unpublish" : "Publish" ?></button>
      </form>
      <form method="post" action="<?= e(url("teacher/doRenameCourse")) ?>" class="inline">
        <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int) $c["id"] ?>">
        <input type="text" name="title" value="<?= e($c["title"]) ?>" minlength="3" maxlength="40" required>
        <button type="submit" class="light">Rename</button>
      </form>
      <form method="post" action="<?= e(url("teacher/doDeleteCourse")) ?>" class="inline" onsubmit="return confirm('Delete this course?');">
        <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int) $c["id"] ?>">
        <button type="submit" class="danger">Delete</button>
      </form>
    </div>

    <?php foreach ($c["levels"] as $i => $l): ?>
      <h4>Level <?= $i + 1 ?>: <?= e($l["title"]) ?></h4>
      <div class="row level-actions">
        <form method="post" action="<?= e(url("teacher/doRenameLevel")) ?>" class="inline">
          <?= csrf_field() ?><input type="hidden" name="level_id" value="<?= (int) $l["id"] ?>">
          <input type="text" name="title" value="<?= e($l["title"]) ?>" minlength="3" maxlength="40" required>
          <button type="submit" class="light">Rename level</button>
        </form>
        <form method="post" action="<?= e(url("teacher/doDeleteLevel")) ?>" class="inline" onsubmit="return confirm('Delete this level and its tasks?');">
          <?= csrf_field() ?><input type="hidden" name="level_id" value="<?= (int) $l["id"] ?>">
          <button type="submit" class="danger">Delete level</button>
        </form>
      </div>

      <table>
        <thead><tr><th>Question</th><th>Accepted answers</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($l["tasks"] as $t): ?>
            <tr>
              <td><?= e($t["question"]) ?></td>
              <td><?= e(implode(", ", $t["answers"])) ?></td>
              <td>
                <a href="<?= e(url("teacher/courses", ["edit" => $t["id"]])) ?>"><button type="button" class="light">Edit</button></a>
                <form method="post" action="<?= e(url("teacher/doDeleteTask")) ?>" class="inline" onsubmit="return confirm('Delete this task?');">
                  <?= csrf_field() ?><input type="hidden" name="task_id" value="<?= (int) $t["id"] ?>">
                  <button type="submit" class="danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endforeach; ?>

    <?php if ($c["levels"]): ?>
      <h4>Add a task</h4>
      <form method="post" action="<?= e(url("teacher/doAddTask")) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
          <label>Level
            <select name="level_id" required>
              <option value="">Select</option>
              <?php foreach ($c["levels"] as $i => $l): ?>
                <option value="<?= (int) $l["id"] ?>">Level <?= $i + 1 ?>: <?= e($l["title"]) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>
        <div class="form-group">
          <label>Question <input type="text" name="taskQ" minlength="5" maxlength="100" required></label>
        </div>
        <div class="form-group">
          <label>Correct answer <input type="text" name="taskA" maxlength="40" required></label>
        </div>
        <button type="submit">Add task</button>
      </form>
    <?php endif; ?>

    <h4>Add a level</h4>
    <form method="post" action="<?= e(url("teacher/doAddLevel")) ?>" class="inline">
      <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int) $c["id"] ?>">
      <input type="text" name="levelName" minlength="3" maxlength="40" placeholder="Level name (3 to 40)" required>
      <button type="submit">Add level</button>
    </form>
  </div>
<?php endforeach; ?>
<?php require __DIR__ . "/../footer.php"; ?>
