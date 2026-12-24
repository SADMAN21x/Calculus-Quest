<?php require __DIR__ . "/../header.php"; ?>
<h2>System data</h2>
<table>
  <thead><tr><th>Course</th><th>Levels</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($courses as $c): ?>
      <tr>
        <td><?= e($c["title"]) ?></td>
        <td><?= (int) $c["level_count"] ?></td>
        <td><?= $c["is_published"] ? "Published" : "Draft" ?></td>
        <td>
          <form method="post" action="<?= e(url("admin/doRenameCourse")) ?>" class="inline">
            <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int) $c["id"] ?>">
            <input type="text" name="title" value="<?= e($c["title"]) ?>" minlength="3" maxlength="40" required>
            <button type="submit" class="light">Edit</button>
          </form>
          <form method="post" action="<?= e(url("admin/doDeleteCourse")) ?>" class="inline" onsubmit="return confirm('Delete this course?');">
            <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int) $c["id"] ?>">
            <button type="submit" class="danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
