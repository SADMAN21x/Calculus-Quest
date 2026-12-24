<?php require __DIR__ . "/../header.php"; ?>
<h2>Level <?= $number ?>: <?= e($level["title"]) ?></h2>
<div class="card">
  <h3>The rule</h3>
  <p class="formula"><?= e($level["rule_text"]) ?></p>
  <p><?= e($level["explanation"]) ?></p>
</div>
<div class="card">
  <h3>Worked examples</h3>
  <?php foreach ($level["examples"] as $example): ?>
    <p><b><?= e($example["expression"]) ?></b><br><span><?= e($example["explanation"]) ?></span></p>
  <?php endforeach; ?>
</div>
<?php if (!empty($level["tip"])): ?>
<div class="card">
  <h3>Remember</h3>
  <p><?= e($level["tip"]) ?></p>
</div>
<?php endif; ?>
<div class="row">
  <a href="<?= e(url("student/quiz", ["level" => $level["id"]])) ?>"><button type="button">Start practice</button></a>
  <a href="<?= e(url("student/learn")) ?>"><button type="button" class="light">Back to levels</button></a>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
