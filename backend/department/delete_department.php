<?php
// backend/department/delete_department.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type = "error") {
  header("Location: ../../pages/departments.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$department_id = (int)($_POST["department_id"] ?? 0);

if ($department_id <= 0) {
  back("Invalid department id.");
}

/* safety: prevent delete if employees exist */
$chk = $conn->prepare("SELECT COUNT(*) AS c FROM employees WHERE department_id=?");
if (!$chk) back("Prepare failed: " . $conn->error);

$chk->bind_param("i", $department_id);
$chk->execute();
$count = (int)($chk->get_result()->fetch_assoc()["c"] ?? 0);
$chk->close();

if ($count > 0) {
  back("Can't delete: this department has employees ($count).");
}

/* delete */
$stmt = $conn->prepare("DELETE FROM departments WHERE department_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error);

$stmt->bind_param("i", $department_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Department deleted successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Delete failed: " . $err);
}
