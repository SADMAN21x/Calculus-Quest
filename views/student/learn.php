<?php require __DIR__ . "/../header.php"; ?>
<?php
$colors = ["#77c93a", "#c084fc", "#38bdf8", "#f59e0b"];
?>
<div class="learn">
  <div>
    <h2>Learn</h2>
    <div id="courseList">
      <?php foreach ($units as $u => $course): ?>
        <div class="unit" style="background-color: <?= $colors[$u % 4] ?>">
          <h3>Unit <?= $u + 1 ?></h3>
          <p><?= e($course["title"]) ?></p>
        </div>
        <div class="path">
          <?php foreach ($course["levels"] as $i => $level): ?>
            <?php
              $shift = (int) round(sin($i * 1.2) * 70);
              $state = $level["done"] ? "done" : ($level["open"] ? "current" : "locked");
              $isCurrent = $i === $course["current"];
              $route = $level["has_lesson"] ? "student/lesson" : "student/quiz";
            ?>
            <div class="<?= $isCurrent ? "step is-current" : "step" ?>" style="transform: translateX(<?= $shift ?>px)">
              <?php if ($isCurrent): ?>
                <span class="start">START</span>
                <svg class="chest <?= $shift > 0 ? "left" : "right" ?>" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Treasure chest">
                  <rect x="6" y="28" width="52" height="28" rx="4" fill="#b45309"/>
                  <path d="M6 32 C6 14 58 14 58 32 Z" fill="#d97706"/>
                  <rect x="6" y="28" width="52" height="6" fill="#fbbf24"/>
                  <rect x="26" y="26" width="12" height="16" rx="3" fill="#fbbf24"/>
                  <circle cx="32" cy="34" r="2.5" fill="#78350f"/>
                  <rect x="6" y="50" width="52" height="6" rx="3" fill="#92400e"/>
                </svg>
              <?php endif; ?>
              <?php if ($level["open"]): ?>
                <a class="node <?= $state ?>" href="<?= e(url($route, ["level" => $level["id"]])) ?>"
                   aria-label="Level <?= $i + 1 ?>: <?= e($level["title"]) ?><?= $level["done"] ? ", completed" : ", start" ?>"><?= $level["done"] ? "&#10003;" : "&#9733;" ?></a>
              <?php else: ?>
                <button type="button" class="node locked" disabled aria-label="Level <?= $i + 1 ?>: <?= e($level["title"]) ?>, locked">&#128274;</button>
              <?php endif; ?>
              <small><?= e($level["title"]) ?><?php if ($level["done"]): ?><br><?= str_repeat("&#9733;", (int) $level["stars"]) ?><?php endif; ?></small>
            </div>
          <?php endforeach; ?>
          <?php if (!$course["levels"]): ?><p>No levels yet.</p><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (!$units): ?><div class="card">No courses are published yet.</div><?php endif; ?>
    </div>
  </div>

  <div class="side">
    <div class="card">
      <h3>Daily goal</h3>
      <p><?= $dailyMet ? "Goal met today. Great work!" : "Finish one level today." ?></p>
      <div class="bar"><i style="width: <?= $dailyMet ? 100 : 0 ?>%"></i></div>
    </div>
    <div class="card">
      <h3>Classroom</h3>
      <div id="leaderboard">
        <?php foreach ($leaders as $i => $s): ?>
          <div class="rank">
            <span class="medal m<?= $i + 1 ?>"><?= $i + 1 ?></span>
            <span class="avatar">
              <?php if (!empty($s["picture"])): ?><img src="uploads/profile/<?= e(basename($s["picture"])) ?>" alt="">
              <?php else: ?><?= e(substr($s["name"], 0, 1)) ?><?php endif; ?>
            </span>
            <span class="who"><?= e($s["name"]) ?></span>
            <span class="pts"><?= (int) $s["xp"] ?> XP</span>
          </div>
        <?php endforeach; ?>
        <?php if (!$leaders): ?>No students yet.<?php endif; ?>
      </div>
    </div>
    <div class="card">
      <h3>XP progress</h3>
      <p>Level <?= user_level((int) $me["xp"]) ?> - <?= (int) $me["xp"] % 100 ?> / 100 XP</p>
      <div class="bar"><i style="width: <?= (int) $me["xp"] % 100 ?>%"></i></div>
    </div>
    <div class="card">
      <h3>Course progress</h3>
      <p><?= $done ?> of <?= $total ?> levels complete</p>
      <div class="bar"><i style="width: <?= $percent ?>%"></i></div>
    </div>
  </div>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
