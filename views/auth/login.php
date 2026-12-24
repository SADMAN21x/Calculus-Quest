<?php require __DIR__ . "/../header.php"; ?>
  <div id="auth">
    <div class="hero">
      <h3>fx Calculus Quest</h3>
      <h1>Learn Calculus<br>Play, Practice,<br><span>Level Up!</span></h1>
      <p>A gamified learning platform to master calculus with lessons, tasks and challenges.</p>
      <svg class="mountain" viewBox="0 0 420 330" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A path up a mountain with the steps Learn, Practice and Level Up">
        <polygon points="10,330 235,70 410,330" fill="#5b3fc4"/>
        <polygon points="170,134 235,70 270,150 215,138" fill="#8b6fe8"/>
        <path d="M125 330 C 55 280, 190 262, 135 222 S 225 170, 238 108" fill="none" stroke="#c4b5fd" stroke-width="11" stroke-linecap="round"/>
        <line x1="236" y1="70" x2="236" y2="22" stroke="#fbbf24" stroke-width="3"/>
        <polygon points="236,22 262,30 236,38" fill="#fbbf24"/>
        <rect x="30" y="248" width="76" height="30" rx="7" fill="#3b82f6"/>
        <text x="68" y="268" fill="#ffffff" font-size="14" font-weight="bold" text-anchor="middle">Learn</text>
        <rect x="85" y="168" width="92" height="30" rx="7" fill="#14b8a6"/>
        <text x="131" y="188" fill="#ffffff" font-size="14" font-weight="bold" text-anchor="middle">Practice</text>
        <rect x="232" y="118" width="96" height="30" rx="7" fill="#f59e0b"/>
        <text x="280" y="138" fill="#ffffff" font-size="14" font-weight="bold" text-anchor="middle">Level Up</text>
      </svg>
    </div>

    <div class="container">
      <?php if ($flash): ?><div class="flash <?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></div><?php endif; ?>
      <form id="loginForm" class="<?= $form === 'loginForm' ? '' : 'hidden' ?>" method="post" action="<?= e(url('auth/doLogin')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <h2>Welcome Back!</h2>
        <div class="form-group">
          <label for="loginEmail">Email</label>
          <input type="text" id="loginEmail" data-rule="email" name="loginEmail" value="<?= e($old["loginEmail"] ?? "") ?>" class="<?= (isset($errors["loginEmail"]) ? "errorBorder" : "") ?>" placeholder="Enter your email">
          <span class="error" id="loginEmailError"><?= e($errors["loginEmail"] ?? "") ?></span>
        </div>
        <div class="form-group">
          <label for="loginPassword">Password</label>
          <input type="password" id="loginPassword" data-rule="nonempty:Password is required." name="loginPassword" class="<?= (isset($errors["loginPassword"]) ? "errorBorder" : "") ?>" placeholder="Enter your password">
          <span class="error" id="loginPasswordError"><?= e($errors["loginPassword"] ?? "") ?></span>
        </div>
        <p class="forgot"><a id="toForgot">Forgot password?</a></p>
        <button type="submit" class="full-btn">Log In</button>
        <p class="center-text">Don't have an account? <a id="toRegister">Create Account</a></p>
        <small class="demo">Demo: student@cq.com / student123, teacher@cq.com / teacher123, officer@cq.com / officer123, admin@cq.com / admin123</small>
      </form>

      <form id="registerForm" class="<?= $form === 'registerForm' ? '' : 'hidden' ?>" method="post" action="<?= e(url('auth/doRegister')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <h2>Create an Account</h2>
        <div class="form-group">
          <label for="regName">Full Name</label>
          <input type="text" id="regName" data-rule="name" name="regName" value="<?= e($old["regName"] ?? "") ?>" class="<?= (isset($errors["regName"]) ? "errorBorder" : "") ?>" placeholder="Enter your name">
          <span class="error" id="regNameError"><?= e($errors["regName"] ?? "") ?></span>
        </div>
        <div class="form-group">
          <label for="regEmail">Email</label>
          <input type="text" id="regEmail" data-rule="email" name="regEmail" value="<?= e($old["regEmail"] ?? "") ?>" class="<?= (isset($errors["regEmail"]) ? "errorBorder" : "") ?>" placeholder="Enter your email">
          <span class="error" id="regEmailError"><?= e($errors["regEmail"] ?? "") ?></span>
        </div>
        <div class="form-group">
          <label for="regRole">Role</label>
          <select id="regRole" data-rule="select:Please select a role." name="regRole" class="<?= (isset($errors["regRole"]) ? "errorBorder" : "") ?>">
            <option value="">Select</option>
            <option value="student"<?= selected($old, "regRole", "student") ?>>Student</option>
            <option value="teacher"<?= selected($old, "regRole", "teacher") ?>>Teacher</option>
            <option value="officer"<?= selected($old, "regRole", "officer") ?>>Complaint Officer</option>
          </select>
          <span class="error" id="regRoleError"><?= e($errors["regRole"] ?? "") ?></span>
        </div>
        <div class="form-group">
          <label for="regPassword">Password</label>
          <input type="password" id="regPassword" data-rule="password" name="regPassword" class="<?= (isset($errors["regPassword"]) ? "errorBorder" : "") ?>" placeholder="Enter your password">
          <span class="error" id="regPasswordError"><?= e($errors["regPassword"] ?? "") ?></span>
        </div>
        <div class="form-group">
          <label for="regConfirm">Confirm Password</label>
          <input type="password" id="regConfirm" data-rule="confirm:regPassword" name="regConfirm" class="<?= (isset($errors["regConfirm"]) ? "errorBorder" : "") ?>" placeholder="Re-enter your password">
          <span class="error" id="regConfirmError"><?= e($errors["regConfirm"] ?? "") ?></span>
        </div>
        <button type="submit" class="full-btn">Create Account</button>
        <p class="center-text"><a class="backToLogin">Already have an account? Log in</a></p>
      </form>

      <form id="forgotForm" class="<?= $form === 'forgotForm' ? '' : 'hidden' ?>" method="post" action="<?= e(url('auth/doForgot')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <h2>Forgot Password?</h2>
        <div class="form-group">
          <label for="forgotEmail">Email</label>
          <input type="text" id="forgotEmail" data-rule="email" name="forgotEmail" value="<?= e($old["forgotEmail"] ?? "") ?>" class="<?= (isset($errors["forgotEmail"]) ? "errorBorder" : "") ?>" placeholder="Enter your email">
          <span class="error" id="forgotEmailError"><?= e($errors["forgotEmail"] ?? "") ?></span>
        </div>
        <button type="submit" class="full-btn">Continue</button>
        <p class="center-text"><a class="backToLogin">Back to log in</a></p>
      </form>

      <form id="resetForm" class="<?= $form === 'resetForm' ? '' : 'hidden' ?>" method="post" action="<?= e(url('auth/doReset')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <h2>Reset Your Password</h2>
        <div class="form-group">
          <label for="resetPassword">New Password</label>
          <input type="password" id="resetPassword" data-rule="password" name="resetPassword" class="<?= (isset($errors["resetPassword"]) ? "errorBorder" : "") ?>" placeholder="Enter new password">
          <span class="error" id="resetPasswordError"><?= e($errors["resetPassword"] ?? "") ?></span>
        </div>
        <div class="form-group">
          <label for="resetConfirm">Confirm New Password</label>
          <input type="password" id="resetConfirm" data-rule="confirm:resetPassword" name="resetConfirm" class="<?= (isset($errors["resetConfirm"]) ? "errorBorder" : "") ?>" placeholder="Re-enter new password">
          <span class="error" id="resetConfirmError"><?= e($errors["resetConfirm"] ?? "") ?></span>
        </div>
        <button type="submit" class="full-btn">Update Password</button>
        <p class="center-text"><a class="backToLogin">Back to log in</a></p>
      </form>
    </div>
  </div>
<?php require __DIR__ . "/../footer.php"; ?>
