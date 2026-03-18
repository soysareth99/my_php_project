<?php
session_start();

/* Protect page */
if (empty($_SESSION["logged_in"])) {
  header("Location: ../login.php");
  exit;
}

$username = $_SESSION["username"] ?? "admin";
$role     = "Administrator";
$loginAt  = $_SESSION["login_time"] ?? null;

/* Save login time once */
if (!$loginAt) {
  $_SESSION["login_time"] = date("Y-m-d H:i:s");
  $loginAt = $_SESSION["login_time"];
}
?>

<?php include "../includes/header.php"; ?>

<div class="app" id="app">
  <?php include "../includes/sidebar.php"; ?>

  <main class="main">
    <?php include "../includes/topbar.php"; ?>

    <div class="row g-3">

      <!-- Profile Card -->
      <div class="col-12 col-lg-4">
        <div class="panel p-4 text-center">
          <div class="avatar mb-3">
            <div class="avatar-circle">
              <?= strtoupper(substr($username, 0, 1)) ?>
            </div>
          </div>

          <h5 class="fw-bold mb-1"><?= htmlspecialchars($username) ?></h5>
          <div class="muted mb-3"><?= $role ?></div>

          <span class="badge badge-soft rounded-pill mb-2">
            <i class="bi bi-shield-check me-1"></i> Active
          </span>

          <div class="muted small mt-2">
            Logged in since<br>
            <?= htmlspecialchars($loginAt) ?>
          </div>
        </div>
      </div>

      <!-- Info -->
      <div class="col-12 col-lg-8">
        <div class="panel p-4">
          <h5 class="fw-semibold mb-3">Account Information</h5>

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="muted small">Username</label>
              <div class="fw-semibold"><?= htmlspecialchars($username) ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label class="muted small">Role</label>
              <div class="fw-semibold"><?= $role ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label class="muted small">Account Type</label>
              <div class="fw-semibold">Local (No Database)</div>
            </div>

            <div class="col-12 col-md-6">
              <label class="muted small">Security</label>
              <div class="fw-semibold">Session-based</div>
            </div>
          </div>

          <hr class="my-4">

          <div class="d-flex gap-2">
            <!-- Demo only -->
            <button class="btn btn-secondary btn-sm" disabled>
              <i class="bi bi-key me-1"></i> Change Password
            </button>

            <a href="logout.php"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Logout now?');">
              <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
          </div>

          <div class="muted small mt-3">
            ⚠ Password change is disabled because this demo uses fixed credentials.
          </div>
        </div>
      </div>

    </div>

  </main>
</div>

<style>
.avatar-circle{
  width:90px;
  height:90px;
  border-radius:50%;
  background:linear-gradient(135deg,#38bdf8,#0ea5e9);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:36px;
  font-weight:700;
  color:#020617;
  margin:auto;
}
</style>

<?php include "../includes/footer.php"; ?>
