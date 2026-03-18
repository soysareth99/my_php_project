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
$month_year = trim($_GET['month_year'] ?? date('Y-m')); // e.g. 2026-01

// Validate month_year format YYYY-MM
if (!preg_match('/^\d{4}-\d{2}$/', $month_year)) {
  $month_year = date('Y-m');
}

$rawLimit = $_GET['limit'] ?? '10';
$limit = ctype_digit((string)$rawLimit) ? (int)$rawLimit : 10;
if ($limit <= 0) $limit = 10;
if ($limit > 200) $limit = 200;

/* Employees for dropdown (include base_salary from positions) */
$employees = [];
$empRes = $conn->query("
  SELECT e.employee_id, e.employee_code, e.employee_name,
         d.department_name,
         p.position_name,
         COALESCE(p.base_salary,0) AS base_salary
  FROM employees e
  LEFT JOIN departments d ON d.department_id = e.department_id
  LEFT JOIN positions p ON p.position_id = e.position_id
  ORDER BY e.employee_name ASC
");
if ($empRes) while($r = $empRes->fetch_assoc()) $employees[] = $r;

/* WHERE */
$where = "WHERE sp.month_year = ?";
$params = [$month_year];
$types  = "s";

if ($q !== '') {
  $where .= " AND (e.employee_code LIKE ? OR e.employee_name LIKE ? OR d.department_name LIKE ? OR p.position_name LIKE ?)";
  $like = "%{$q}%";
  $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
  $types .= "ssss";
}

/* COUNT */
$sqlCount = "
  SELECT COUNT(*) AS c
  FROM salary_payments sp
  LEFT JOIN employees e ON e.employee_id = sp.employee_id
  LEFT JOIN departments d ON d.department_id = e.department_id
  LEFT JOIN positions p ON p.position_id = e.position_id
  $where
";
$stmtC = $conn->prepare($sqlCount);
$stmtC->bind_param($types, ...$params);
$stmtC->execute();
$totalFiltered = (int)($stmtC->get_result()->fetch_assoc()['c'] ?? 0);
$stmtC->close();

/* LIST */
$sql = "
  SELECT sp.salary_id, sp.employee_id, sp.month_year,
         sp.basic_salary, sp.bonus, sp.deduction, sp.net_salary, sp.paid_date,
         e.employee_code, e.employee_name,
         d.department_name,
         p.position_name, COALESCE(p.base_salary,0) AS base_salary
  FROM salary_payments sp
  LEFT JOIN employees e ON e.employee_id = sp.employee_id
  LEFT JOIN departments d ON d.department_id = e.department_id
  LEFT JOIN positions p ON p.position_id = e.position_id
  $where
  ORDER BY sp.salary_id DESC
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

        <!-- Left: month_year + search -->
        <form method="get" class="d-flex flex-wrap gap-2 align-items-center">
          <input type="month"
                 name="month_year"
                 value="<?= h($month_year) ?>"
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
                data-bs-target="#addSalaryModal">
          <i class="bi bi-cash-coin me-1"></i> Add Salary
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
              <th>Position</th>
              <th style="width:120px;">Month</th>
              <th style="width:130px;">Basic</th>
              <th style="width:110px;">Bonus</th>
              <th style="width:120px;">Deduction</th>
              <th style="width:130px;">Net</th>
              <th style="width:130px;">Paid Date</th>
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
                  <td><?= h($row['position_name'] ?? '—') ?></td>
                  <td><?= h($row['month_year'] ?? '') ?></td>

                  <td>$<?= number_format((float)($row['basic_salary'] ?? 0), 2) ?></td>
                  <td>$<?= number_format((float)($row['bonus'] ?? 0), 2) ?></td>
                  <td>$<?= number_format((float)($row['deduction'] ?? 0), 2) ?></td>
                  <td class="fw-semibold">$<?= number_format((float)($row['net_salary'] ?? 0), 2) ?></td>
                  <td><?= h($row['paid_date'] ?? '—') ?></td>

                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-ghost btn-sm"
                              data-bs-toggle="modal"
                              data-bs-target="#editSalaryModal"
                              data-id="<?= (int)$row['salary_id'] ?>"
                              data-employee="<?= (int)$row['employee_id'] ?>"
                              data-monthyear="<?= h($row['month_year'] ?? '') ?>"
                              data-basic="<?= h($row['basic_salary'] ?? 0) ?>"
                              data-bonus="<?= h($row['bonus'] ?? 0) ?>"
                              data-deduction="<?= h($row['deduction'] ?? 0) ?>"
                              data-net="<?= h($row['net_salary'] ?? 0) ?>"
                              data-paid="<?= h($row['paid_date'] ?? '') ?>">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <form method="post"
                            action="../backend/salary/delete_salary.php"
                            onsubmit="return confirm('Delete this salary record?');">
                        <input type="hidden" name="salary_id" value="<?= (int)$row['salary_id'] ?>">
                        <input type="hidden" name="month_year" value="<?= h($month_year) ?>">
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
                <td colspan="11" class="text-center muted py-4">
                  No salary records found for this month.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Footer -->
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="muted small">
          Showing <b><?= min($limit, $totalFiltered) ?></b> of <b><?= $totalFiltered ?></b> records
        </div>

        <!-- ✅ Limit (align right) -->
        <form method="get" class="d-flex gap-2 align-items-center">
          <input type="hidden" name="month_year" value="<?= h($month_year) ?>">
          <input type="hidden" name="q" value="<?= h($q) ?>">
          <select name="limit" class="form-select form-select-sm" style="width:80px;" onchange="this.form.submit()">
            <?php foreach([5,10,20,50,100,200] as $n): ?>
              <option value="<?= $n ?>" <?= $limit===$n?'selected':'' ?>><?= $n ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
    </div>
    <?php include __DIR__ ."/partials/salary_add_modal.php"; ?>
    <?php include __DIR__ ."/partials/salary_edit_modal.php"; ?>




  </main>
</div>

<script>
  function calcNet(basic, bonus, deduction){
    basic = parseFloat(basic || 0);
    bonus = parseFloat(bonus || 0);
    deduction = parseFloat(deduction || 0);
    return (basic + bonus - deduction).toFixed(2);
  }

  // Add modal: auto basic from position base_salary + auto net
  const addEmp = document.getElementById('add_employee_id');
  const addBasic = document.getElementById('add_basic_salary');
  const addBonus = document.getElementById('add_bonus');
  const addDed   = document.getElementById('add_deduction');
  const addNet   = document.getElementById('add_net_salary');

  function updateAddNet(){
    addNet.value = calcNet(addBasic.value, addBonus.value, addDed.value);
  }

  if (addEmp && addBasic) {
    addEmp.addEventListener('change', () => {
      const opt = addEmp.options[addEmp.selectedIndex];
      const sal = opt ? (opt.getAttribute('data-salary') || '0') : '0';
      if (!addBasic.value) addBasic.value = sal;
      updateAddNet();
    });
    ['input','change'].forEach(ev=>{
      addBasic.addEventListener(ev, updateAddNet);
      addBonus.addEventListener(ev, updateAddNet);
      addDed.addEventListener(ev, updateAddNet);
    });
    updateAddNet();
  }

  // Edit modal fill + net calc
  const editModal = document.getElementById('editSalaryModal');
  const eBasic = document.getElementById('edit_basic_salary');
  const eBonus = document.getElementById('edit_bonus');
  const eDed   = document.getElementById('edit_deduction');
  const eNet   = document.getElementById('edit_net_salary');

  function updateEditNet(){
    eNet.value = calcNet(eBasic.value, eBonus.value, eDed.value);
  }

  if (editModal) {
    editModal.addEventListener('show.bs.modal', function(e){
      const btn = e.relatedTarget;
      document.getElementById('edit_salary_id').value   = btn.getAttribute('data-id') || '';
      document.getElementById('edit_employee_id').value = btn.getAttribute('data-employee') || '';
      document.getElementById('edit_month_year').value  = btn.getAttribute('data-monthyear') || '';
      eBasic.value = btn.getAttribute('data-basic') || '0';
      eBonus.value = btn.getAttribute('data-bonus') || '0';
      eDed.value   = btn.getAttribute('data-deduction') || '0';
      document.getElementById('edit_paid_date').value = btn.getAttribute('data-paid') || '';
      updateEditNet();
    });

    ['input','change'].forEach(ev=>{
      eBasic.addEventListener(ev, updateEditNet);
      eBonus.addEventListener(ev, updateEditNet);
      eDed.addEventListener(ev, updateEditNet);
    });
  }
</script>

<?php include "../includes/footer.php"; ?>
