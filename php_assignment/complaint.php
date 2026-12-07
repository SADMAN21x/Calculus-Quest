<?php

function clean(string $data): string {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// Starting values
$complaintText = "";
$complaintErr = "";
$successMsg = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $complaintText = clean($_POST["complaintText"] ?? "");

    
    if ($complaintText === "") {
        $complaintErr = "Please describe your problem";
    } elseif (strlen($complaintText) < 10) {
        $complaintErr = "Description must be at least 10 characters";
    }

    
    if ($complaintErr === "") {
        $successMsg = "Complaint submitted: " . htmlspecialchars($complaintText);
        $complaintText = ""; // Clear textarea after success
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Complaints - Calculus Quest</title>
  <link rel="stylesheet" href="../shared/common.css">
  <link rel="stylesheet" href="student.css">
</head>
<body>
  <div class="layout">
    <div class="sidebar">
      <h3>fx Calculus Quest</h3>
      <div id="nav"></div>
      <a class="logout" id="logoutBtn">Log Out</a>
    </div>
    <div>
      <div class="topbar" id="topbar"></div>
      <div class="main">
        <h2>Submit a complaint</h2>
        <div class="card">
          <?php if ($successMsg !== ""): ?>
            <p style="color: green; font-weight: bold;"><?= $successMsg ?></p>
          <?php endif; ?>

          <form id="complaintForm" method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>" novalidate>
            <div class="form-group">
              <label for="complaintText">Describe the problem</label>
              <textarea id="complaintText" name="complaintText" rows="3"><?= htmlspecialchars($complaintText) ?></textarea>
              <span class="error" id="complaintTextError"><?= $complaintErr ?></span>
            </div>
            <button type="submit">Submit complaint</button>
          </form>
        </div>

        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Issue</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="complaintBody"></tbody>
        </table>
      </div>
    </div>
  </div>
  <script src="../shared/app.js"></script>
  <script src="complaint.js"></script>
</body>
</html>