<?php
session_start();

if(empty($_SESSION["logged_in"])){
    header("location: login.php");
    exit();
}


require "../db/db_connection.php";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* -----------------------------
  Cards (5)
------------------------------*/

// 1) Total Employees
$totalEmployees = (int)($conn->query("SELECT COUNT(*) c FROM employees")->fetch_assoc()['c'] ?? 0);

// 2) Total Departments
$totalDepartments = (int)($conn->query("SELECT COUNT(*) c FROM departments")->fetch_assoc()['c'] ?? 0);

// 3) Total Positions
$totalPositions = (int)($conn->query("SELECT COUNT(*) c FROM positions")->fetch_assoc()['c'] ?? 0);

// 4) Attendance Today (count)
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) c FROM attendance WHERE attendance_date=?");
$stmt->bind_param("s", $today);
$stmt->execute();
$attendanceToday = (int)($stmt->get_result()->fetch_assoc()['c'] ?? 0);
$stmt->close();

// 5) Payroll This Month (sum net_salary)
$monthYear = date('Y-m'); // e.g. 2026-01
$stmt = $conn->prepare("SELECT COALESCE(SUM(net_salary),0) total FROM salary_payments WHERE month_year=?");
$stmt->bind_param("s", $monthYear);
$stmt->execute();
$payrollThisMonth = (float)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
$stmt->close();


/* -----------------------------
  Pie Chart: Attendance Status Today (Present/Late/Absent)
------------------------------*/
$pieLabels = ["Present","Late","Absent"];
$pieData = [0,0,0];

$stmt = $conn->prepare("
  SELECT status, COUNT(*) c
  FROM attendance
  WHERE attendance_date=?
  GROUP BY status
");
$stmt->bind_param("s", $today);
$stmt->execute();
$rs = $stmt->get_result();
while($r = $rs->fetch_assoc()){
  $st = $r['status'] ?? '';
  $c  = (int)($r['c'] ?? 0);
  if ($st === "Present") $pieData[0] = $c;
  elseif ($st === "Late") $pieData[1] = $c;
  elseif ($st === "Absent") $pieData[2] = $c;
}
$stmt->close();


/* -----------------------------
  Column Chart: Payroll last 6 months (sum net_salary by month_year)
------------------------------*/
$months = [];
for($i=5; $i>=0; $i--){
  $months[] = date('Y-m', strtotime("-$i month"));
}

$colLabels = $months;
$colData = array_fill(0, count($months), 0.0);

$in = implode(",", array_fill(0, count($months), "?"));
$types = str_repeat("s", count($months));

$sql = "
  SELECT month_year, COALESCE(SUM(net_salary),0) total
  FROM salary_payments
  WHERE month_year IN ($in)
  GROUP BY month_year
  ORDER BY month_year ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$months);
$stmt->execute();
$rs = $stmt->get_result();

$map = [];
while($r = $rs->fetch_assoc()){
  $map[$r['month_year']] = (float)$r['total'];
}
$stmt->close();

foreach($months as $idx => $m){
  $colData[$idx] = $map[$m] ?? 0.0;
}


/* -----------------------------
  ONE Table: Recent Attendance (latest 10)
------------------------------*/
$recentAttendance = [];
$sql = "
  SELECT a.attendance_id, a.attendance_date, a.check_in, a.check_out, a.status,
         e.employee_code, e.employee_name,
         d.department_name
  FROM attendance a
  LEFT JOIN employees e ON e.employee_id = a.employee_id
  LEFT JOIN departments d ON d.department_id = e.department_id
  ORDER BY a.attendance_id DESC
  LIMIT 10
";
$res = $conn->query($sql);
if($res) while($row = $res->fetch_assoc()) $recentAttendance[] = $row;

?>

<?php include "../includes/header.php"; ?>

<div class="app" id="app">
  <?php include "../includes/sidebar.php"; ?>

  <main class="main">
    <?php include "../includes/topbar.php"; ?>

    <!-- Cards -->
    <div class="row g-3 mb-3">
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="muted small">Employees</div>
              <div class="fw-bold fs-4"><?= number_format($totalEmployees) ?></div>
            </div>
            <div class="icon-badge"><i class="bi bi-people"></i></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-3">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="muted small">Departments</div>
              <div class="fw-bold fs-4"><?= number_format($totalDepartments) ?></div>
            </div>
            <div class="icon-badge"><i class="bi bi-diagram-3"></i></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-2">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="muted small">Positions</div>
              <div class="fw-bold fs-4"><?= number_format($totalPositions) ?></div>
            </div>
            <div class="icon-badge"><i class="bi bi-briefcase"></i></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-lg-2">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="muted small">Attendance Today</div>
              <div class="fw-bold fs-4"><?= number_format($attendanceToday) ?></div>
            </div>
            <div class="icon-badge"><i class="bi bi-calendar-check"></i></div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-2">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <div class="muted small">Payroll (<?= h($monthYear) ?>)</div>
              <div class="fw-bold fs-5">$<?= number_format($payrollThisMonth, 2) ?></div>
            </div>
            <div class="icon-badge"><i class="bi bi-cash-coin"></i></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row: Pie + Column -->
    <div class="row g-3 mb-3">
      <!-- Pie -->
      <div class="col-12 col-lg-4">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="fw-semibold">Attendance Status (Today)</div>
            <div class="muted small"><?= h($today) ?></div>
          </div>
          <div style="height:260px;">
            <canvas id="pieChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Column -->
      <div class="col-12 col-lg-8">
        <div class="panel p-3">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="fw-semibold">Payroll Last 6 Months</div>
            <div class="muted small">Sum of net_salary</div>
          </div>
          <div style="height:260px;">
            <canvas id="barChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- ONLY ONE TABLE -->
    <div class="panel p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-semibold">Recent Attendance</div>
        <a class="btn btn-ghost btn-sm" href="attendance.php">
          <i class="bi bi-arrow-right"></i> View all
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-darkx table-hover align-middle mb-0">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th>Employee</th>
              <th>Department</th>
              <th style="width:130px;">Date</th>
              <th style="width:110px;">Check-in</th>
              <th style="width:110px;">Check-out</th>
              <th style="width:120px;">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recentAttendance)): ?>
              <?php foreach($recentAttendance as $i => $r): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td>
                    <div class="fw-semibold"><?= h($r['employee_name'] ?? '—') ?></div>
                    <div class="muted small"><?= h($r['employee_code'] ?? '') ?></div>
                  </td>
                  <td><?= h($r['department_name'] ?? '—') ?></td>
                  <td><?= h($r['attendance_date'] ?? '—') ?></td>
                  <td><?= h($r['check_in'] ?? '—') ?></td>
                  <td><?= h($r['check_out'] ?? '—') ?></td>
                  <td><span class="badge badge-soft rounded-pill"><?= h($r['status'] ?? '—') ?></span></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center muted py-4">No attendance records.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // PIE: Attendance status today
  new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: <?= json_encode($pieLabels) ?>,
      datasets: [{
        data: <?= json_encode($pieData) ?>
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'bottom' } }
    }
  });

  // BAR: Payroll last 6 months
  new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($colLabels) ?>,
      datasets: [{
        label: 'Payroll',
        data: <?= json_encode($colData) ?>
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>

<?php include "../includes/footer.php"; ?>
