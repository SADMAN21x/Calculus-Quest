<?php require __DIR__ . "/../header.php"; ?>
<div class="banner">
  <h2>Welcome, <?= e($me["name"]) ?>!</h2>
  <p>Monitor reports, review content and handle student complaints.</p>
</div>
<div class="grid">
  <div class="card"><small>Total complaints</small><b class="stat"><?= $counts["Total"] ?></b></div>
  <div class="card"><small>Pending</small><b class="stat"><?= $counts["Pending"] ?></b></div>
  <div class="card"><small>In progress</small><b class="stat"><?= $counts["In Progress"] ?></b></div>
  <div class="card"><small>Resolved</small><b class="stat"><?= $counts["Resolved"] ?></b></div>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
