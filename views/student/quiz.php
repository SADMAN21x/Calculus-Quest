<?php require __DIR__ . "/../header.php"; ?>
<h2><?= e($level["title"]) ?> - Question <?= $quiz["i"] + 1 ?>/<?= count($quiz["tasks"]) ?></h2>

<div class="card">
  <h3><?= e($task["question"]) ?></h3>
  <?php if (!$quiz["checked"]): ?>
    <form method="post" action="<?= e(url("student/doQuizAnswer")) ?>" data-validate data-ajax="answer" novalidate>
      <?= csrf_field() ?>
      <div class="form-group">
        <input type="text" id="ans" name="ans" class="<?= (isset($errors["ans"]) ? "errorBorder" : "") ?>" data-rule="nonempty:Type your answer first."
               placeholder="Your answer, e.g. 3x^2" autocomplete="off" autofocus>
        <span class="error"><?= e($errors["ans"] ?? "") ?></span>
      </div>
      <button type="submit">Check</button>
    </form>
  <?php endif; ?>
    <!-- hidden until the answer is checked; ajax.js shows it without reloading the page -->
    <form method="post" action="<?= e(url("student/doQuizNext")) ?>" data-next<?= $quiz["checked"] ? "" : " hidden" ?>>
      <?= csrf_field() ?>
      <p data-feedback aria-live="polite"><?= e($quiz["feedback"]) ?></p>
      <button type="submit"><?= $quiz["i"] + 1 < count($quiz["tasks"]) ? "Next" : "Finish" ?></button>
    </form>
</div>

<?php if ($level["has_lesson"]): ?>
  <p><a href="<?= e(url("student/lesson", ["level" => $level["id"]])) ?>">Review the lesson</a></p>
<?php endif; ?>
<?php require __DIR__ . "/../footer.php"; ?>
