<?php
// backend/department/add_department.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type = "error") {
  header("Location: ../../pages/departments.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$department_name = trim($_POST["department_name"] ?? "");

if ($department_name === "") {
  back("Department name is required!");
}

/* optional: prevent duplicate name */
$chk = $conn->prepare("SELECT department_id FROM departments WHERE department_name=? LIMIT 1");
if (!$chk) back("Prepare failed: " . $conn->error);
$chk->bind_param("s", $department_name);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();

if ($exists) {
  back("Department already exists!");
}

/* insert */
$stmt = $conn->prepare("INSERT INTO departments (department_name) VALUES (?)");
if (!$stmt) back("Prepare failed: " . $conn->error);

$stmt->bind_param("s", $department_name);

if ($stmt->execute()) {
  $stmt->close();
  back("Department added successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Insert failed: " . $err);
}
