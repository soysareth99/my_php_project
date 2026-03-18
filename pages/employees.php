<?php
session_start();
require "../db/db_connection.php";

function h($s)
{
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/* -----------------------------
  Flash via GET (from backend)
------------------------------*/
$success = trim($_GET['success'] ?? '');
$error   = trim($_GET['error'] ?? '');

/* -----------------------------
  GET filters
------------------------------*/
$q = trim($_GET['q'] ?? '');
$rawLimit = $_GET['limit'] ?? '10';
$limit = (ctype_digit((string)$rawLimit) ? (int)$rawLimit : 10);
if ($limit <= 0) $limit = 10;
if ($limit > 200) $limit = 200;

/* -----------------------------
  Dropdown data for modals
------------------------------*/
$departments = [];
$positions   = [];

$dRes = $conn->query("SELECT department_id, department_name FROM departments ORDER BY department_name ASC");
if ($dRes) while ($r = $dRes->fetch_assoc()) $departments[] = $r;

$pRes = $conn->query("SELECT position_id, position_name, base_salary FROM positions ORDER BY position_name ASC");
if ($pRes) while ($r = $pRes->fetch_assoc()) $positions[] = $r;

/* -----------------------------
  COUNT (filtered total)
------------------------------*/
$where = "";
$params = [];
$types = "";

if ($q !== '') {
  $where = "WHERE (e.employee_code LIKE ? OR e.employee_name LIKE ? OR d.department_name LIKE ? OR p.position_name LIKE ?)";
  $like = "%{$q}%";
  $params = [$like, $like, $like, $like];
  $types = "ssss";
}

$sqlCount = "
  SELECT COUNT(*) AS c
  FROM employees e
  LEFT JOIN departments d ON d.department_id = e.department_id
  LEFT JOIN positions p ON p.position_id = e.position_id
  $where
";
$stmtC = $conn->prepare($sqlCount);
if ($where !== '') $stmtC->bind_param($types, ...$params);
$stmtC->execute();
$totalFiltered = (int)($stmtC->get_result()->fetch_assoc()['c'] ?? 0);
$stmtC->close();

/* -----------------------------
  LIST
------------------------------*/
$sql = "
  SELECT e.employee_id, e.employee_code, e.employee_name, e.gender, e.dob, e.hire_date,
         e.department_id, e.position_id,
         d.department_name,
         p.position_name, p.base_salary
  FROM employees e
  LEFT JOIN departments d ON d.department_id = e.department_id
  LEFT JOIN positions p ON p.position_id = e.position_id
  $where
  ORDER BY e.employee_id DESC
  LIMIT $limit
";
$stmt = $conn->prepare($sql);
if ($where !== '') $stmt->bind_param($types, ...$params);
$stmt->execute();
$list = $stmt->get_result();
?>

<?php include "../includes/header.php"; ?>

<div class="app" id="app">
  <?php include "../includes/sidebar.php"; ?>

  <main class="main">
    <?php include "../includes/topbar.php"; ?>

    <!-- Toast message -->
    <?php if ($success !== '' || $error !== ''): ?>
      <script>
        window.addEventListener('DOMContentLoaded', () => {
          const msg = <?= json_encode($success !== '' ? $success : $error) ?>;
          const type = <?= json_encode($success !== '' ? 'success' : 'danger') ?>;
          if (window.showToast) showToast(msg, type);
          else alert(msg);
        });
      </script>
    <?php endif; ?>

    <!-- Toolbar (Search left, Add right) -->
    <div class="panel mb-3">
      <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">

        <!-- LEFT: Search -->
        <form method="get" action="" class="d-flex gap-2 align-items-center">
          <div class="position-relative">
            <i class="bi bi-search position-absolute"
              style="left:10px; top:50%; transform:translateY(-50%); color:#9fb2d8;"></i>

            <input type="text"
              name="q"
              value="<?= h($q) ?>"
              placeholder="Search employee..."
              class="form-control form-control-sm ps-4"
              style="width:280px;">
          </div>

          <button class="btn btn-ghost btn-sm" type="submit" title="Search">
            <i class="bi bi-arrow-right-circle"></i>
          </button>
        </form>

        <!-- RIGHT: Add -->
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
          <i class="bi bi-person-plus me-1"></i> Add New
        </button>

      </div>
    </div>

    <!-- Table -->
    <div class="panel">
      <div class="table-responsive">
        <table class="table table-darkx table-hover align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Code</th>
              <th>Employee</th>
              <th>Department</th>
              <th>Position</th>
              <th>Salary</th>
              <th>Hire Date</th>
              <th style="width:120px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($list && $list->num_rows > 0): ?>
              <?php $i = 0;
              while ($row = $list->fetch_assoc()): $i++; ?>
                <tr>
                  <td><?= $i ?></td>
                  <td><span class="badge badge-soft rounded-pill"><?= h($row['employee_code'] ?? 'N/A') ?></span></td>

                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width:34px;height:34px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.10);">
                        <i class="bi bi-person"></i>
                      </div>
                      <div>
                        <div class="fw-semibold"><?= h($row['employee_name'] ?? '') ?></div>
                        <div class="muted small"><?= h($row['gender'] ?? '') ?></div>
                      </div>
                    </div>
                  </td>

                  <td><?= h($row['department_name'] ?? '—') ?></td>
                  <td><?= h($row['position_name'] ?? '—') ?></td>
                  <td>$<?= number_format((float)($row['base_salary'] ?? 0), 2) ?></td>
                  <td><?= h($row['hire_date'] ?? '—') ?></td>

                  <td>
                    <div class="d-flex gap-2">
                      <button
                        class="btn btn-ghost btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#editEmployeeModal"
                        data-id="<?= (int)$row['employee_id'] ?>"
                        data-code="<?= h($row['employee_code'] ?? '') ?>"
                        data-name="<?= h($row['employee_name'] ?? '') ?>"
                        data-gender="<?= h($row['gender'] ?? 'Male') ?>"
                        data-dob="<?= h($row['dob'] ?? '') ?>"
                        data-department="<?= (int)($row['department_id'] ?? 0) ?>"
                        data-position="<?= (int)($row['position_id'] ?? 0) ?>"
                        data-hire="<?= h($row['hire_date'] ?? '') ?>"
                        title="Edit">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <form method="post" action="../backend/employee/delete_employee.php"
                        onsubmit="return confirm('Delete this employee?');">
                        <input type="hidden" name="employee_id" value="<?= (int)$row['employee_id'] ?>">
                        <button class="btn btn-ghost btn-sm" type="submit" title="Delete">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" class="text-center muted py-4">No employees found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Under table footer: count left, limit right -->
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="muted small">
          Showing <b><?= min($limit, $totalFiltered) ?></b> of <b><?= $totalFiltered ?></b> records
        </div>

        <!-- ✅ Limit (align right) -->
        <form method="get" action="" class="d-flex gap-2 align-items-center">
          <input type="hidden" name="q" value="<?= h($q) ?>">

          <select name="limit"
            class="form-select form-select-sm"
            style="width:80px;"
            onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50, 100, 200] as $n): ?>
              <option value="<?= $n ?>" <?= $limit === $n ? 'selected' : '' ?>>
                <?= $n ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>

      </div>

    </div>

    <!-- Modals -->
    <?php include __DIR__ . "/partials/employee_add_modal.php"; ?>
    <?php include __DIR__ . "/partials/employee_edit_modal.php"; ?>

  </main>
</div>

<script>
  // Fill edit modal
  const editModal = document.getElementById('editEmployeeModal');
  if (editModal) {
    editModal.addEventListener('show.bs.modal', function(event) {
      const btn = event.relatedTarget;

      document.getElementById('edit_employee_id').value = btn.getAttribute('data-id') || '';
      document.getElementById('edit_employee_code').value = btn.getAttribute('data-code') || '';
      document.getElementById('edit_employee_name').value = btn.getAttribute('data-name') || '';
      document.getElementById('edit_gender').value = btn.getAttribute('data-gender') || 'Male';
      document.getElementById('edit_dob').value = btn.getAttribute('data-dob') || '';
      document.getElementById('edit_hire_date').value = btn.getAttribute('data-hire') || '';
      document.getElementById('edit_department_id').value = btn.getAttribute('data-department') || '';
      document.getElementById('edit_position_id').value = btn.getAttribute('data-position') || '';
    });
  }
</script>

<?php include "../includes/footer.php"; ?>