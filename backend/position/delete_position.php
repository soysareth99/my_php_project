<?php
// backend/position/delete_position.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type="error"){
  header("Location: ../../pages/positions.php?$type=" . urlencode($msg));
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$position_id = (int)($_POST["position_id"] ?? 0);
if ($position_id <= 0) back("Invalid position id.");

/* safety: prevent delete if employees exist */
$chk = $conn->prepare("SELECT COUNT(*) AS c FROM employees WHERE position_id=?");
if (!$chk) back("Prepare failed: " . $conn->error);
$chk->bind_param("i", $position_id);
$chk->execute();
$count = (int)($chk->get_result()->fetch_assoc()["c"] ?? 0);
$chk->close();

if ($count > 0) {
  back("Can't delete: this position is used by employees ($count).");
}

/* delete */
$stmt = $conn->prepare("DELETE FROM positions WHERE position_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error);
$stmt->bind_param("i", $position_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Position deleted successfully!", "success");
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Delete failed: " . $err);
}
