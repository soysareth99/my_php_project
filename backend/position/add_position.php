<?php
// backend/position/add_position.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type="error"){
  header("Location: ../../pages/positions.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$position_name = trim($_POST["position_name"] ?? "");
$base_salary   = trim($_POST["base_salary"] ?? "");

if ($position_name === "") back("Position name is required!");
if ($base_salary === "" || !is_numeric($base_salary) || (float)$base_salary < 0) {
  back("Base salary must be a valid number.");
}

$base_salary = (float)$base_salary;

/* prevent duplicate name */
$chk = $conn->prepare("SELECT position_id FROM positions WHERE position_name=? LIMIT 1");
if (!$chk) back("Prepare failed: " . $conn->error);
$chk->bind_param("s", $position_name);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();
if ($exists) back("Position already exists!");

/* insert */
$stmt = $conn->prepare("INSERT INTO positions (position_name, base_salary) VALUES (?,?)");
if (!$stmt) back("Prepare failed: " . $conn->error);
$stmt->bind_param("sd", $position_name, $base_salary);

if ($stmt->execute()) {
  $stmt->close();
  back("Position added successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Insert failed: " . $err);
}
