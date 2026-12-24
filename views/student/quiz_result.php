<?php require __DIR__ . "/../header.php"; ?>
<div class="card">
  <h2><?= $result["pass"] ? "Level complete!" : "Keep practising" ?></h2>
  <p>
    Score <?= (int) $result["right"] ?>/<?= (int) $result["total"] ?> -
    <?= $result["pass"] ? (int) $result["stars"] . " stars earned, next level unlocked." : "You need 60% to unlock the next level." ?>
  </p>
  <a href="<?= e(url("student/learn")) ?>"><button type="button">Back to levels</button></a>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
