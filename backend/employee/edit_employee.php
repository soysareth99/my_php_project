<?php
// backend/employee/edit_employee.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type = "error") {
  header("Location: ../../pages/employees.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$employee_id   = (int)($_POST["employee_id"] ?? 0);
$employee_code = trim($_POST["employee_code"] ?? "");
$employee_name = trim($_POST["employee_name"] ?? "");
$gender        = $_POST["gender"] ?? "Male";
$dob           = trim($_POST["dob"] ?? "");
$hire_date     = trim($_POST["hire_date"] ?? "");
$department_id = trim($_POST["department_id"] ?? "");
$position_id   = trim($_POST["position_id"] ?? "");

/* validate */
if ($employee_id <= 0) {
  back("Invalid employee id.");
}
if ($employee_name === "") {
  back("Employee name is required!");
}

/* normalize nulls */
$dob       = ($dob === "") ? null : $dob;
$hire_date = ($hire_date === "") ? null : $hire_date;
$department_id = ($department_id === "") ? null : (int)$department_id;
$position_id   = ($position_id === "") ? null : (int)$position_id;

/* keep old code if empty */
if ($employee_code === "") {
  $stmtOld = $conn->prepare("SELECT employee_code FROM employees WHERE employee_id=?");
  if (!$stmtOld) back("Prepare failed: " . $conn->error);
  $stmtOld->bind_param("i", $employee_id);
  $stmtOld->execute();
  $old = $stmtOld->get_result()->fetch_assoc();
  $stmtOld->close();

  $employee_code = $old["employee_code"] ?? "";
  if ($employee_code === "") {
    // fallback generate if nothing exists
    $r = $conn->query("SELECT MAX(employee_id) AS m FROM employees");
    $maxId = (int)($r ? ($r->fetch_assoc()["m"] ?? 0) : 0);
    $employee_code = "EMP-" . str_pad((string)($maxId + 1), 4, "0", STR_PAD_LEFT);
  }
}

/* update */
$stmt = $conn->prepare("
  UPDATE employees
  SET employee_code=?, employee_name=?, gender=?, dob=?, department_id=?, position_id=?, hire_date=?
  WHERE employee_id=?
");

if (!$stmt) {
  back("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
  "ssssissi",
  $employee_code,
  $employee_name,
  $gender,
  $dob,
  $department_id,
  $position_id,
  $hire_date,
  $employee_id
);

if ($stmt->execute()) {
  $stmt->close();
  back("Employee updated successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Update failed: " . $err);
}
