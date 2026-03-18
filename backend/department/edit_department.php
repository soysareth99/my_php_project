<?php
// backend/department/edit_department.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type = "error") {
  header("Location: ../../pages/departments.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$department_id   = (int)($_POST["department_id"] ?? 0);
$department_name = trim($_POST["department_name"] ?? "");

if ($department_id <= 0) {
  back("Invalid department id.");
}
if ($department_name === "") {
  back("Department name is required!");
}

/* optional: prevent duplicate name (ignore same id) */
$chk = $conn->prepare("
  SELECT department_id
  FROM departments
  WHERE department_name = ? AND department_id <> ?
  LIMIT 1
");
if (!$chk) back("Prepare failed: " . $conn->error);

$chk->bind_param("si", $department_name, $department_id);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();

if ($exists) {
  back("Another department with this name already exists!");
}

/* update */
$stmt = $conn->prepare("UPDATE departments SET department_name=? WHERE department_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error);

$stmt->bind_param("si", $department_name, $department_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Department updated successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Update failed: " . $err);
}
