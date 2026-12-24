<?php require __DIR__ . "/../header.php"; ?>
<h2>Exam results</h2>

<?php if (!$history): ?>
  <div class="card">
    <p>No results yet. Finish a level in Learn and your score will appear here.</p>
    <a href="<?= e(url("student/learn")) ?>"><button type="button">Go to Learn</button></a>
  </div>
<?php else: ?>
  <div class="grid">
    <div class="card"><small>Attempts</small><b class="stat"><?= count($history) ?></b></div>
    <div class="card"><small>Levels passed</small><b class="stat"><?= $passed ?> / <?= $total ?></b></div>
    <div class="card"><small>Average score</small><b class="stat"><?= $average ?>%</b></div>
  </div>

  <table>
    <thead><tr><th>Date</th><th>Course</th><th>Level</th><th>Score</th><th>Result</th><th>Stars</th></tr></thead>
    <tbody>
      <?php foreach ($history as $h): ?>
        <tr>
          <td><?= e(substr($h["created_at"], 0, 10)) ?></td>
          <td><?= e($h["course_title"]) ?></td>
          <td><?= e($h["level_title"]) ?></td>
          <td><?= (int) $h["score"] ?>/<?= (int) $h["total"] ?></td>
          <td><?= $h["passed"] ? "Passed" : "Try again" ?></td>
          <td><?= $h["passed"] ? (int) $h["stars"] . " Stars" : "-" ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php require __DIR__ . "/../footer.php"; ?>
