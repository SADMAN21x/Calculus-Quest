<?php
// Shared page top. Every view starts with: require __DIR__ . "/../header.php";
// Variables from the controller: $user, $title, $active, $scripts, $errors, $old
$user = $user ?? null;
$title = $title ?? "Calculus Quest";
$active = $active ?? "";
$scripts = $scripts ?? [];
$errors = $errors ?? [];
$old = $old ?? [];
$flash = take_flash();

$menus = [
    "student" => [
        ["student/dashboard", "Dashboard"], ["student/learn", "Learn"], ["student/practice", "Practice"],
        ["student/community", "Community"], ["student/complaint", "Complaints"], ["student/results", "Results"],
        ["profile/index", "Profile"],
    ],
    "teacher" => [
        ["teacher/dashboard", "Dashboard"], ["teacher/courses", "Courses"], ["teacher/tasks", "Tasks"],
        ["teacher/students", "Students"], ["profile/index", "Profile"],
    ],
    "admin" => [
        ["admin/dashboard", "Dashboard"], ["admin/users", "Users"], ["admin/content", "Content"],
        ["admin/tasks", "Tasks"], ["admin/logs", "System Logs"], ["profile/index", "Profile"],
    ],
    "officer" => [
        ["officer/dashboard", "Dashboard"], ["officer/complaints", "Complaints"], ["officer/review", "Content Review"],
        ["officer/students", "Students"], ["officer/sms", "SMS"], ["profile/index", "Profile"],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> - Calculus Quest</title>
  <link rel="stylesheet" href="assets/css/common.css">
<?php if ($user): ?>
  <link rel="stylesheet" href="assets/css/<?= e($user["role"]) ?>.css">
  <?php if ($active === "Profile"): ?><link rel="stylesheet" href="assets/css/profile.css"><?php endif; ?>
<?php else: ?>
  <link rel="stylesheet" href="assets/css/auth.css">
<?php endif; ?>
</head>
<body>
<?php if ($user): ?>
  <div class="layout">
    <div class="sidebar">
      <h3>fx Calculus Quest</h3>
      <div id="nav">
        <?php foreach ($menus[$user["role"]] as $item): ?>
          <a href="<?= e(url($item[0])) ?>"<?= $item[1] === $active ? ' class="active"' : "" ?>><?= e($item[1]) ?></a>
        <?php endforeach; ?>
      </div>
      <a class="logout-link" href="<?= e(url("auth/logout")) ?>">Log Out</a>
    </div>
    <div>
      <div class="topbar">
        <span><?= e($user["name"]) ?> (<?= e($user["role"]) ?>)</span>
        <span class="avatar">
          <?php if (!empty($user["picture"])): ?>
            <img src="uploads/profile/<?= e(basename($user["picture"])) ?>" alt="">
          <?php else: ?>
            <?= e(substr($user["name"], 0, 1)) ?>
          <?php endif; ?>
        </span>
      </div>
      <div class="main">
        <?php if ($flash): ?>
          <div class="flash <?= e($flash["type"]) ?>"><?= e($flash["message"]) ?></div>
        <?php endif; ?>
<?php endif; ?>
