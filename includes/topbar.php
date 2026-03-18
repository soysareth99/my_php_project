<?php
$userName = $_SESSION['user_name'] ?? 'Admin';

/* Page title auto-change */
$page = basename($_SERVER['PHP_SELF']);
$pages = [
  'dashboard.php'   => 'Dashboard',
  'employees.php'   => 'Employees',
  'departments.php' => 'Departments',
  'positions.php'   => 'Positions',
  'attendance.php'  => 'Attendance',
  'salary.php'      => 'Salary',
  'profile.php'      => 'Profile'
];
$pageTitle = $pages[$page] ?? 'Dashboard';
?>

<header class="topbar">

  <!-- LEFT -->
  <div class="d-flex align-items-center gap-2">
    <button class="btn btn-ghost" id="toggleSidebar" type="button">
      <i class="bi bi-list"></i>
    </button>

    <div class="fw-bold fs-5">
      <?= htmlspecialchars($pageTitle) ?>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="d-flex align-items-center gap-3">

    <span class="small text-muted">
      <?= date('d M Y') ?>
    </span>

    <div class="dropdown">
      <button class="btn btn-ghost btn-sm dropdown-toggle"
              data-bs-toggle="dropdown">
        <i class="bi bi-person-circle me-1"></i>
        <?= htmlspecialchars($userName) ?>
      </button>

      <ul class="dropdown-menu dropdown-menu-end dropdown-dark">
        <li>
          <a class="dropdown-item" href="profile.php">
            <i class="bi bi-person me-2"></i> Profile
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item text-danger" href="logout.php">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
          </a>
        </li>
      </ul>
    </div>

  </div>

</header>
