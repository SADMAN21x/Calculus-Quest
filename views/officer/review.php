<?php require __DIR__ . "/../header.php"; ?>
<h2>Content review</h2>
<?php if (!$posts): ?><p>No posts yet.</p><?php endif; ?>
<?php foreach ($posts as $post): ?>
  <div class="card">
    <b><?= e($post["author"] ?? "Deleted user") ?></b>
    <small><?= e($post["created_at"]) ?></small>
    <p><?= e($post["body"]) ?></p>
    <div class="row">
      <form method="post" action="<?= e(url("officer/doLike")) ?>" class="inline">
        <?= csrf_field() ?><input type="hidden" name="post_id" value="<?= (int) $post["id"] ?>">
        <button type="submit" class="light">Like <?= (int) $post["likes"] ?></button>
      </form>
      <form method="post" action="<?= e(url("officer/doRemovePost")) ?>" class="inline" onsubmit="return confirm('Remove this post?');">
        <?= csrf_field() ?><input type="hidden" name="post_id" value="<?= (int) $post["id"] ?>">
        <button type="submit" class="danger">Remove</button>
      </form>
    </div>
    <?php foreach ($post["comments"] as $c): ?>
      <div class="comment"><b><?= e($c["author"] ?? "Deleted user") ?>: </b><span><?= e($c["body"]) ?></span></div>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>
<?php require __DIR__ . "/../footer.php"; ?>
