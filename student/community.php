<?php require __DIR__ . "/../header.php"; ?>
<h2>Community</h2>
<div class="card">
  <form method="post" action="<?= e(url("student/doPost")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="postText">Share something</label>
      <textarea id="postText" name="postText" rows="3" class="<?= (isset($errors["postText"]) ? "errorBorder" : "") ?>" data-rule="text:Post:5:200"><?= e($old["postText"] ?? "") ?></textarea>
      <span class="error"><?= e($errors["postText"] ?? "") ?></span>
    </div>
    <button type="submit">Post</button>
  </form>
</div>

<?php if (!$posts): ?><p>No posts yet.</p><?php endif; ?>
<?php foreach ($posts as $post): ?>
  <div class="card">
    <b><?= e($post["author"] ?? "Deleted user") ?></b>
    <small><?= e($post["created_at"]) ?></small>
    <p><?= e($post["body"]) ?></p>
    <div class="row">
      <form method="post" action="<?= e(url("student/doLike")) ?>" class="inline" data-ajax="like">
        <?= csrf_field() ?><input type="hidden" name="post_id" value="<?= (int) $post["id"] ?>">
        <button type="submit" class="light">Like <?= (int) $post["likes"] ?></button>
      </form>
      <form method="post" action="<?= e(url("student/doComment")) ?>" class="inline">
        <?= csrf_field() ?><input type="hidden" name="post_id" value="<?= (int) $post["id"] ?>">
        <input type="text" name="comment" maxlength="100" placeholder="Write a comment (2 to 100)" required>
        <button type="submit" class="light">Comment</button>
      </form>
      <?php if ((int) $post["user_id"] === (int) $me["id"]): ?>
        <form method="post" action="<?= e(url("student/doDeletePost")) ?>" class="inline" onsubmit="return confirm('Remove this post?');">
          <?= csrf_field() ?><input type="hidden" name="post_id" value="<?= (int) $post["id"] ?>">
          <button type="submit" class="danger">Remove</button>
        </form>
      <?php endif; ?>
    </div>
    <?php foreach ($post["comments"] as $c): ?>
      <div class="comment"><b><?= e($c["author"] ?? "Deleted user") ?>: </b><span><?= e($c["body"]) ?></span></div>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>
<?php require __DIR__ . "/../footer.php"; ?>
