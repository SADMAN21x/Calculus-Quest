<?php require __DIR__ . "/../header.php"; ?>
<div class="banner">
  <h2>Practice</h2>
  <p>Sharpen your skills with mixed questions, then see what a derivative looks like on a graph.</p>
</div>

<div class="grid">
  <div class="card"><small>Questions answered</small><b class="stat"><?= $answered ?></b></div>
  <div class="card"><small>Correct answers</small><b class="stat"><?= $correct ?></b></div>
  <div class="card"><small>Accuracy</small><b class="stat"><?= $accuracy ?>%</b></div>
</div>

<div class="card">
  <h3>Quick practice</h3>
  <p>Five random questions from the levels you have unlocked. Each correct answer gives +5 XP.</p>
  <form method="post" action="<?= e(url("student/doPracticeStart")) ?>">
    <?= csrf_field() ?>
    <button type="submit"<?= $canStart ? "" : " disabled" ?>>Start quick practice</button>
  </form>
</div>

<div class="card">
  <h3>Graph explorer</h3>
  <p>Choose a function and move the slider. The orange line touches the curve at the red point, and its slope is the derivative at that point.</p>
  <div class="row">
    <label>Function
      <select id="fn">
        <option>x^2</option>
        <option>x^3</option>
        <option>sin x</option>
        <option>e^x</option>
        <option>0.5x^3 - 2x</option>
      </select>
    </label>
    <label>x = <b id="xLabel">1.0</b>
      <input type="range" id="x0" min="-4" max="4" step="0.1" value="1">
    </label>
  </div>
  <canvas id="cv" width="720" height="380" role="img" aria-label="Graph of the chosen function with its tangent line"></canvas>
  <div id="info"></div>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
