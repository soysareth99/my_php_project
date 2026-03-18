<?php
// backend/position/edit_position.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type="error"){
  header("Location: ../../pages/positions.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$position_id   = (int)($_POST["position_id"] ?? 0);
$position_name = trim($_POST["position_name"] ?? "");
$base_salary   = trim($_POST["base_salary"] ?? "");

if ($position_id <= 0) back("Invalid position id.");
if ($position_name === "") back("Position name is required!");
if ($base_salary === "" || !is_numeric($base_salary) || (float)$base_salary < 0) {
  back("Base salary must be a valid number.");
}

$base_salary = (float)$base_salary;

/* prevent duplicate name (ignore same id) */
$chk = $conn->prepare("
  SELECT position_id
  FROM positions
  WHERE position_name=? AND position_id<>?
  LIMIT 1
");
if (!$chk) back("Prepare failed: " . $conn->error);
$chk->bind_param("si", $position_name, $position_id);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();
if ($exists) back("Another position with this name already exists!");

/* update */
$stmt = $conn->prepare("UPDATE positions SET position_name=?, base_salary=? WHERE position_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error);
$stmt->bind_param("sdi", $position_name, $base_salary, $position_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Position updated successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Update failed: " . $err);
}
