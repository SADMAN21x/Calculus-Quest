<?php require __DIR__ . "/../header.php"; ?>
<div class="banner">
  <h2>Welcome, <?= e($me["name"]) ?>!</h2>
  <p>Manage your courses and track student progress.</p>
</div>
<div class="grid">
  <div class="card"><small>Students</small><b class="stat"><?= $studentCount ?></b></div>
  <div class="card"><small>Courses</small><b class="stat"><?= $courseCount ?></b></div>
  <div class="card"><small>Pending tasks</small><b class="stat"><?= $pending ?></b></div>
  <div class="card"><small>Avg. progress</small><b class="stat"><?= $average ?>%</b></div>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
