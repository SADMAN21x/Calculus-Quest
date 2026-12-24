<?php require __DIR__ . "/../header.php"; ?>
<h2>Users</h2>
<div class="card">
  <form method="post" action="<?= e(url("admin/doAddUser")) ?>" data-validate novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="newName">Full name</label>
      <input type="text" id="newName" name="newName" value="<?= e($old["newName"] ?? "") ?>" class="<?= (isset($errors["newName"]) ? "errorBorder" : "") ?>" data-rule="name">
      <span class="error"><?= e($errors["newName"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="newEmail">Email</label>
      <input type="text" id="newEmail" name="newEmail" value="<?= e($old["newEmail"] ?? "") ?>" class="<?= (isset($errors["newEmail"]) ? "errorBorder" : "") ?>" data-rule="email">
      <span class="error"><?= e($errors["newEmail"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="newRole">Role</label>
      <select id="newRole" name="newRole" class="<?= (isset($errors["newRole"]) ? "errorBorder" : "") ?>" data-rule="select:Please select a role.">
        <option value="">Select</option>
        <option value="student"<?= selected($old, "newRole", "student") ?>>Student</option>
        <option value="teacher"<?= selected($old, "newRole", "teacher") ?>>Teacher</option>
        <option value="officer"<?= selected($old, "newRole", "officer") ?>>Complaint Officer</option>
        <option value="admin"<?= selected($old, "newRole", "admin") ?>>Admin</option>
      </select>
      <span class="error"><?= e($errors["newRole"] ?? "") ?></span>
    </div>
    <div class="form-group">
      <label for="newPass">Password</label>
      <input type="password" id="newPass" name="newPass" class="<?= (isset($errors["newPass"]) ? "errorBorder" : "") ?>" data-rule="password">
      <span class="error"><?= e($errors["newPass"] ?? "") ?></span>
    </div>
    <button type="submit">Add user</button>
  </form>
</div>

<table>
  <thead><tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= e($u["name"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
          <?php if ((int) $u["id"] === (int) $me["id"]): ?>
            <?= e($u["role"]) ?> (you)
          <?php else: ?>
            <form method="post" action="<?= e(url("admin/doChangeRole")) ?>" class="inline">
              <?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int) $u["id"] ?>">
              <select name="role" onchange="this.form.submit()">
                <?php foreach (["student" => "Student", "teacher" => "Teacher", "officer" => "Complaint Officer", "admin" => "Admin"] as $value => $label): ?>
                  <option value="<?= $value ?>"<?= $u["role"] === $value ? " selected" : "" ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
              <noscript><button type="submit" class="light">Save</button></noscript>
            </form>
          <?php endif; ?>
        </td>
        <td>
          <?php if ((int) $u["id"] !== (int) $me["id"]): ?>
            <form method="post" action="<?= e(url("admin/doDeleteUser")) ?>" class="inline" onsubmit="return confirm('Delete this user?');">
              <?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int) $u["id"] ?>">
              <button type="submit" class="danger">Delete</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . "/../footer.php"; ?>
