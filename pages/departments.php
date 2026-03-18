<?php
session_start();
if(empty($_SESSION["logged_in"])){
    header("location: login.php");
    exit();
}
require "../db/db_connection.php";

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* -----------------------------
  Flash messages (from backend)
------------------------------*/
$success = trim($_GET['success'] ?? '');
$error   = trim($_GET['error'] ?? '');

/* -----------------------------
  Filters
------------------------------*/
$q = trim($_GET['q'] ?? '');
$rawLimit = $_GET['limit'] ?? '10';
$limit = ctype_digit((string)$rawLimit) ? (int)$rawLimit : 10;
if ($limit <= 0) $limit = 10;
if ($limit > 200) $limit = 200;

/* -----------------------------
  COUNT
------------------------------*/
$where = "";
$params = [];
$types = "";

if ($q !== '') {
  $where = "WHERE department_name LIKE ?";
  $like = "%{$q}%";
  $params = [$like];
  $types = "s";
}

$sqlCount = "SELECT COUNT(*) AS c FROM departments $where";
$stmtC = $conn->prepare($sqlCount);
if ($where !== '') $stmtC->bind_param($types, ...$params);
$stmtC->execute();
$totalFiltered = (int)($stmtC->get_result()->fetch_assoc()['c'] ?? 0);
$stmtC->close();

/* -----------------------------
  LIST
------------------------------*/
$sql = "
  SELECT department_id, department_name, created_at
  FROM departments
  $where
  ORDER BY department_id DESC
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

        <!-- Search -->
        <form method="get" class="d-flex gap-2 align-items-center">
          <div class="position-relative">
            <i class="bi bi-search position-absolute"
               style="left:10px; top:50%; transform:translateY(-50%); color:#9fb2d8;"></i>

            <input type="text"
                   name="q"
                   value="<?= h($q) ?>"
                   class="form-control form-control-sm ps-4"
                   placeholder="Search department..."
                   style="width:260px;">
          </div>
        </form>

        <!-- Add -->
        <button class="btn btn-primary btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#addDepartmentModal">
          <i class="bi bi-plus-circle me-1"></i> Add Department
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
              <th>Department Name</th>
              <th>Created</th>
              <th style="width:120px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($list && $list->num_rows > 0): ?>
              <?php $i=0; while($row = $list->fetch_assoc()): $i++; ?>
                <tr>
                  <td><?= $i ?></td>
                  <td class="fw-semibold"><?= h($row['department_name']) ?></td>
                  <td class="muted"><?= h($row['created_at'] ?? '—') ?></td>
                  <td>
                    <div class="d-flex gap-2">
                      <button class="btn btn-ghost btn-sm"
                              data-bs-toggle="modal"
                              data-bs-target="#editDepartmentModal"
                              data-id="<?= (int)$row['department_id'] ?>"
                              data-name="<?= h($row['department_name']) ?>">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <form method="post"
                            action="../backend/department/delete_department.php"
                            onsubmit="return confirm('Delete this department?');">
                        <input type="hidden" name="department_id" value="<?= (int)$row['department_id'] ?>">
                        <button class="btn btn-ghost btn-sm">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center muted py-4">
                  No departments found.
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
    <?php include __DIR__ . "/partials/department_add_modal.php"; ?>
    <?php include __DIR__ . "/partials/department_edit_modal.php"; ?>

  </main>
</div>

<script>
  // Fill edit modal
  const editDept = document.getElementById('editDepartmentModal');
  if (editDept) {
    editDept.addEventListener('show.bs.modal', function (e) {
      const btn = e.relatedTarget;
      document.getElementById('edit_department_id').value = btn.getAttribute('data-id');
      document.getElementById('edit_department_name').value = btn.getAttribute('data-name');
    });
  }
</script>

<?php include "../includes/footer.php"; ?>
