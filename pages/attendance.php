<?php
session_start();
if(empty($_SESSION["logged_in"])){
    header("location: login.php");
    exit();
}
require "../db/db_connection.php";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* Flash from backend */
$success = trim($_GET['success'] ?? '');
$error   = trim($_GET['error'] ?? '');

/* Filters */
$q = trim($_GET['q'] ?? '');
$date = trim($_GET['date'] ?? date('Y-m-d')); // default today

$rawLimit = $_GET['limit'] ?? '10';
$limit = ctype_digit((string)$rawLimit) ? (int)$rawLimit : 10;
if ($limit <= 0) $limit = 10;
if ($limit > 200) $limit = 200;

/* Employees for Add modal (dropdown) */
$employees = [];
$empRes = $conn->query("
  SELECT e.employee_id, e.employee_code, e.employee_name,
         d.department_name
  FROM employees e
  LEFT JOIN departments d ON d.department_id = e.department_id
  ORDER BY e.employee_name ASC
");
if ($empRes) while($r = $empRes->fetch_assoc()) $employees[] = $r;

/* WHERE */
$where = "WHERE a.attendance_date = ?";
$params = [$date];
$types = "s";

if ($q !== '') {
  $where .= " AND (e.employee_code LIKE ? OR e.employee_name LIKE ? OR d.department_name LIKE ? OR a.status LIKE ?)";
  $like = "%{$q}%";
  $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
  $types .= "ssss";
}

/* COUNT */
$sqlCount = "
  SELECT COUNT(*) AS c
  FROM attendance a
  LEFT JOIN employees e ON e.employee_id = a.employee_id
  LEFT JOIN departments d ON d.department_id = e.department_id
  $where
";
$stmtC = $conn->prepare($sqlCount);
$stmtC->bind_param($types, ...$params);
$stmtC->execute();
$totalFiltered = (int)($stmtC->get_result()->fetch_assoc()['c'] ?? 0);
$stmtC->close();

/* LIST */
$sql = "
  SELECT a.attendance_id, a.employee_id, a.attendance_date, a.check_in, a.check_out, a.status,
         e.employee_code, e.employee_name,
         d.department_name
  FROM attendance a
  LEFT JOIN employees e ON e.employee_id = a.employee_id
  LEFT JOIN departments d ON d.department_id = e.department_id
  $where
  ORDER BY a.attendance_id DESC
  LIMIT $limit
";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$list = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<div class="app" id="app">
  <?php include "../includes/sidebar.php"; ?>

  <main class="main">
    <?php include "../includes/topbar.php"; ?>

    <!-- Toast -->
    <?php if ($success !== '' || $error !== ''): ?>
      <script>
        window.addEventListener('DOMContentLoaded', () => {
          const msg  = <?= json_encode($success !== '' ? $success : $error) ?>;
          const type = <?= json_encode($success !== '' ? 'success' : 'danger') ?>;
          if (window.showToast) showToast(msg, type);
          else alert(msg);
        });
      </script>
    <?php endif; ?>

    <!-- Toolbar -->
    <div class="panel mb-3">
      <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">

        <!-- Left: Date + Search -->
        <form method="get" class="d-flex flex-wrap gap-2 align-items-center">
          <input type="date"
                 name="date"
                 value="<?= h($date) ?>"
                 class="form-control form-control-sm"
                 style="width:170px;">

          <div class="position-relative">
            <i class="bi bi-search position-absolute"
               style="left:10px; top:50%; transform:translateY(-50%); color:#9fb2d8;"></i>

            <input type="text"
                   name="q"
                   value="<?= h($q) ?>"
                   class="form-control form-control-sm ps-4"
                   placeholder="Search employee..."
                   style="width:260px;">
          </div>

          <button class="btn btn-ghost btn-sm" type="submit" title="Filter">
            <i class="bi bi-funnel"></i>
          </button>
        </form>

        <!-- Right: Add -->
        <button class="btn btn-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#addAttendanceModal">
          <i class="bi bi-plus-circle me-1"></i> Add Attendance
        </button>

      </div>
    </div>

    <!-- Table -->
    <div class="panel">
      <div class="table-responsive">
        <table class="table table-darkx table-hover align-middle">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th>Employee</th>
              <th>Department</th>
              <th style="width:140px;">Date</th>
              <th style="width:120px;">Check-in</th>
              <th style="width:120px;">Check-out</th>
              <th style="width:120px;">Status</th>
              <th style="width:120px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($list && $list->num_rows > 0): ?>
              <?php $i=0; while($row = $list->fetch_assoc()): $i++; ?>
                <tr>
                  <td><?= $i ?></td>

                  <td>
                    <div class="fw-semibold"><?= h($row['employee_name'] ?? '—') ?></div>
                    <div class="muted small"><?= h($row['employee_code'] ?? '') ?></div>
                  </td>

                  <td><?= h($row['department_name'] ?? '—') ?></td>
                  <td><?= h($row['attendance_date'] ?? '—') ?></td>
                  <td><?= h($row['check_in'] ?? '—') ?></td>
                  <td><?= h($row['check_out'] ?? '—') ?></td>

                  <td>
                    <span class="badge badge-soft rounded-pill">
                      <?= h($row['status'] ?? '—') ?>
                    </span>
                  </td>

                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-ghost btn-sm"
                              data-bs-toggle="modal"
                              data-bs-target="#editAttendanceModal"
                              data-id="<?= (int)$row['attendance_id'] ?>"
                              data-date="<?= h($row['attendance_date'] ?? '') ?>"
                              data-checkin="<?= h($row['check_in'] ?? '') ?>"
                              data-checkout="<?= h($row['check_out'] ?? '') ?>"
                              data-status="<?= h($row['status'] ?? 'Present') ?>">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <form method="post"
                            action="../backend/attendance/delete_attendance.php"
                            onsubmit="return confirm('Delete this attendance record?');">
                        <input type="hidden" name="attendance_id" value="<?= (int)$row['attendance_id'] ?>">
                        <input type="hidden" name="date" value="<?= h($date) ?>">
                        <input type="hidden" name="q" value="<?= h($q) ?>">
                        <button class="btn btn-ghost btn-sm" type="submit">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center muted py-4">No attendance found for this date.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Under table footer -->
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="muted small">
          Showing <b><?= min($limit, $totalFiltered) ?></b> of <b><?= $totalFiltered ?></b> records
        </div>

        <!-- ✅ Limit (align right) -->
        <form method="get" class="d-flex gap-2 align-items-center">
          <input type="hidden" name="date" value="<?= h($date) ?>">
          <input type="hidden" name="q" value="<?= h($q) ?>">
          <select name="limit"
                  class="form-select form-select-sm"
                  style="width:80px;"
                  onchange="this.form.submit()">
            <?php foreach([5,10,20,50,100,200] as $n): ?>
              <option value="<?= $n ?>" <?= $limit===$n?'selected':'' ?>><?= $n ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
    </div>

    <!-- Modals -->
    <?php include __DIR__ . "/partials/attendance_add_modal.php"; ?>
    <?php include __DIR__ . "/partials/attendance_edit_modal.php"; ?>

  </main>
</div>

<script>
  // Fill edit modal
  const editAtt = document.getElementById('editAttendanceModal');
  if (editAtt) {
    editAtt.addEventListener('show.bs.modal', function (e) {
      const btn = e.relatedTarget;
      document.getElementById('edit_attendance_id').value   = btn.getAttribute('data-id') || '';
      document.getElementById('edit_attendance_date').value = btn.getAttribute('data-date') || '';
      document.getElementById('edit_check_in').value        = btn.getAttribute('data-checkin') || '';
      document.getElementById('edit_check_out').value       = btn.getAttribute('data-checkout') || '';
      document.getElementById('edit_status').value          = btn.getAttribute('data-status') || 'Present';
    });
  }
</script>

<?php include "../includes/footer.php"; ?>
