<?php require __DIR__ . "/../header.php"; ?>
<h2>Quick practice - Question <?= $practice["i"] + 1 ?>/<?= count($practice["tasks"]) ?></h2>
<div class="card">
  <small>From: <?= e($task["level_title"]) ?></small>
  <h3><?= e($task["question"]) ?></h3>
  <?php if (!$practice["checked"]): ?>
    <form method="post" action="<?= e(url("student/doPracticeAnswer")) ?>" data-validate data-ajax="answer" novalidate>
      <?= csrf_field() ?>
      <div class="form-group">
        <input type="text" id="pans" name="pans" class="<?= (isset($errors["pans"]) ? "errorBorder" : "") ?>" data-rule="nonempty:Type your answer first."
               placeholder="Your answer, e.g. 3x^2" autocomplete="off" autofocus>
        <span class="error"><?= e($errors["pans"] ?? "") ?></span>
      </div>
      <button type="submit">Check</button>
    </form>
  <?php endif; ?>
    <!-- hidden until the answer is checked; ajax.js shows it without reloading the page -->
    <form method="post" action="<?= e(url("student/doPracticeNext")) ?>" data-next<?= $practice["checked"] ? "" : " hidden" ?>>
      <?= csrf_field() ?>
      <p data-feedback aria-live="polite"><?= e($practice["feedback"]) ?></p>
      <button type="submit"><?= $practice["i"] + 1 < count($practice["tasks"]) ? "Next" : "Finish" ?></button>
    </form>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
