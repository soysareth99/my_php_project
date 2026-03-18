<?php
// backend/employee/delete_employee.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type = "error") {
  header("Location: ../../pages/employees.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$employee_id = (int)($_POST["employee_id"] ?? 0);
if ($employee_id <= 0) {
  back("Invalid employee id.");
}

/* -----------------------------
  Safety checks (optional tables)
  - attendance
  - salary_payments
------------------------------*/
function tableExists(mysqli $conn, string $table): bool {
  $stmt = $conn->prepare("
    SELECT COUNT(*) AS c
    FROM information_schema.tables
    WHERE table_schema = DATABASE() AND table_name = ?
  ");
  $stmt->bind_param("s", $table);
  $stmt->execute();
  $c = (int)($stmt->get_result()->fetch_assoc()["c"] ?? 0);
  $stmt->close();
  return $c > 0;
}

if (tableExists($conn, "attendance")) {
  $chk = $conn->prepare("SELECT COUNT(*) AS c FROM attendance WHERE employee_id=?");
  $chk->bind_param("i", $employee_id);
  $chk->execute();
  $a = (int)($chk->get_result()->fetch_assoc()["c"] ?? 0);
  $chk->close();

  if ($a > 0) back("Can't delete: this employee has attendance records ($a).");
}

if (tableExists($conn, "salary_payments")) {
  $chk = $conn->prepare("SELECT COUNT(*) AS c FROM salary_payments WHERE employee_id=?");
  $chk->bind_param("i", $employee_id);
  $chk->execute();
  $s = (int)($chk->get_result()->fetch_assoc()["c"] ?? 0);
  $chk->close();

  if ($s > 0) back("Can't delete: this employee has salary payment records ($s).");
}

/* -----------------------------
  Delete
------------------------------*/
$stmt = $conn->prepare("DELETE FROM employees WHERE employee_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error);

$stmt->bind_param("i", $employee_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Employee deleted successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Delete failed: " . $err);
}
