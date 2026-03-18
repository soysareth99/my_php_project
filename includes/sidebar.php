<?php
// detect current page for active menu
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
  <!-- Brand -->
  <div class="brand">
    <div class="logo">HR</div>
    <div class="text">
      <div class="t1">Employee</div>
      <div class="t2">Management</div>
    </div>
  </div>

  <!-- Menu -->
  <nav class="menu">
    <a href="dashboard.php" class="navlink <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
      <i class="bi bi-speedometer"></i>
      <span>Dashboard</span>
    </a>

    <a href="departments.php" class="navlink <?= $currentPage == 'departments.php' ? 'active' : '' ?>">
      <i class="bi bi-diagram-3"></i>
      <span>Departments</span>
    </a>

    <a href="positions.php" class="navlink <?= $currentPage == 'positions.php' ? 'active' : '' ?>">
      <i class="bi bi-briefcase"></i>
      <span>Positions</span>
    </a>

    <a href="employees.php" class="navlink <?= $currentPage == 'employees.php' ? 'active' : '' ?>">
      <i class="bi bi-people"></i>
      <span>Employees</span>
    </a>

    <a href="attendance.php" class="navlink <?= $currentPage == 'attendance.php' ? 'active' : '' ?>">
      <i class="bi bi-calendar-check"></i>
      <span>Attendance</span>
    </a>

    <a href="salary.php" class="navlink <?= $currentPage == 'salary.php' ? 'active' : '' ?>">
      <i class="bi bi-cash-coin"></i>
      <span>Salary</span>
    </a>
  </nav>

  <!-- Bottom -->
  <div class="sidebar-bottom">
    <a href="profile.php" class="navlink">
      <i class="bi bi-person-circle"></i>
      <span>Profile</span>
    </a>


    <a href="logout.php" class="navlink text-danger">
      <i class="bi bi-box-arrow-right"></i>
      <span>Logout</span>
    </a>
  </div>
</aside>