<?php require __DIR__ . "/../header.php"; ?>
<div class="card">
  <h2>Practice complete!</h2>
  <p>You got <?= (int) $result["right"] ?> of <?= (int) $result["total"] ?> correct and earned <?= (int) $result["right"] * 5 ?> XP.</p>
  <div class="row">
    <form method="post" action="<?= e(url("student/doPracticeStart")) ?>" class="inline">
      <?= csrf_field() ?>
      <button type="submit">Practise again</button>
    </form>
    <a href="<?= e(url("student/practice")) ?>"><button type="button" class="light">Back to practice</button></a>
  </div>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
