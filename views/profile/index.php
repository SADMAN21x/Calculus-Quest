<?php require __DIR__ . "/../header.php"; ?>
<h2>Profile</h2>
<div class="card">
  <div class="row photo-row">
    <span class="avatar">
      <?php if (!empty($me["picture"])): ?><img src="uploads/profile/<?= e(basename($me["picture"])) ?>" alt="">
      <?php else: ?><?= e(substr($me["name"], 0, 1)) ?><?php endif; ?>
    </span>
    <form method="post" action="<?= e(url("profile/doPicture")) ?>" enctype="multipart/form-data" class="inline">
      <?= csrf_field() ?>
      <input type="file" name="picture" accept=".jpg,.jpeg,.png,.gif" required>
      <button type="submit" class="light">Upload picture</button>
    </form>
    <?php if (!empty($me["picture"])): ?>
      <form method="post" action="<?= e(url("profile/doRemovePicture")) ?>" class="inline">
        <?= csrf_field() ?>
        <button type="submit" class="light">Remove picture</button>
      </form>
    <?php endif; ?>
  </div>
  <?php if (e($errors["picture"] ?? "") !== ""): ?><span class="error"><?= e($errors["picture"] ?? "") ?></span><?php endif; ?>
  <small class="note">JPG, PNG or GIF, under 150 KB.</small>

  <form method="post" action="<?= e(url("profile/doUpdate")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="profName">Full name</label>
      <input type="text" id="profName" name="profName" value="<?= e($old["profName"] ?? "") ?>" class="<?= (isset($errors["profName"]) ? "errorBorder" : "") ?>" data-rule="name">
      <span class="error"><?= e($errors["profName"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="profEmail">Email</label>
      <input type="text" id="profEmail" name="profEmail" value="<?= e($old["profEmail"] ?? "") ?>" class="<?= (isset($errors["profEmail"]) ? "errorBorder" : "") ?>" data-rule="email">
      <span class="error"><?= e($errors["profEmail"] ?? "") ?></span>
    </div>
    <button type="submit">Save changes</button>
  </form>
</div>

<div class="card">
  <h3>Change password</h3>
  <form method="post" action="<?= e(url("profile/doPassword")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="oldPass">Current password</label>
      <input type="password" id="oldPass" name="oldPass" class="<?= (isset($errors["oldPass"]) ? "errorBorder" : "") ?>" data-rule="nonempty:Current password is required.">
      <span class="error"><?= e($errors["oldPass"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="newPassword">New password</label>
      <input type="password" id="newPassword" name="newPassword" class="<?= (isset($errors["newPassword"]) ? "errorBorder" : "") ?>" data-rule="password">
      <span class="error"><?= e($errors["newPassword"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="confirmPassword">Confirm new password</label>
      <input type="password" id="confirmPassword" name="confirmPassword" class="<?= (isset($errors["confirmPassword"]) ? "errorBorder" : "") ?>" data-rule="confirm:newPassword">
      <span class="error"><?= e($errors["confirmPassword"] ?? "") ?></span>
    </div>
    <button type="submit">Update password</button>
  </form>
</div>

<div class="card">
  <h3>Delete account</h3>
  <form method="post" action="<?= e(url("profile/doDelete")) ?>" onsubmit="return confirm('Delete your account permanently?');">
    <?= csrf_field() ?>
    <button type="submit" class="danger">Delete my account</button>
  </form>
</div>
<?php require __DIR__ . "/../footer.php"; ?>
