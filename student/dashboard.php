<?php require __DIR__ . "/../header.php"; ?>
<div class="banner">
  <h2>Welcome back, <?= e($me["name"]) ?>!</h2>
  <p>Continue your learning journey.</p>
</div>

<div class="grid">
  <div class="card"><small>Level</small><b class="stat"><?= user_level((int) $me["xp"]) ?></b></div>
  <div class="card"><small>XP</small><b class="stat"><?= (int) $me["xp"] ?></b></div>
  <div class="card"><small>Completed</small><b class="stat"><?= $done ?> / <?= $total ?></b></div>
  <div class="card"><small>Streak</small><b class="stat"><?= (int) $me["streak"] ?> days</b></div>
</div>

<div class="card">
  <h3>Continue learning</h3>
  <?php if ($next): ?>
    <div class="level-row">
      <span><?= e($next["course_title"]) ?> - <?= e($next["title"]) ?></span>
      <a href="<?= e(url($next["has_lesson"] ? "student/lesson" : "student/quiz", ["level" => $next["id"]])) ?>"><button type="button">Continue</button></a>
    </div>
  <?php else: ?>
    <p>All levels complete. Great work!</p>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Your progress: <?= $percent ?>%</h3>
  <div class="bar"><i style="width: <?= $percent ?>%"></i></div>
  <p><?= $dailyMet ? "Daily target met today." : "Daily target: finish one level today." ?></p>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
