<?php
// backend/attendance/delete_attendance.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type="error", $date="", $q=""){
  $url = "../../pages/attendance.php?".$type."=".urlencode($msg);
  if ($date !== "") $url .= "&date=" . urlencode($date);
  if ($q !== "")    $url .= "&q=" . urlencode($q);
  header("Location: $url");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$attendance_id = (int)($_POST["attendance_id"] ?? 0);
$date = trim($_POST["date"] ?? "");
$q    = trim($_POST["q"] ?? "");

if ($attendance_id <= 0) {
  back("Invalid attendance id.", "error", $date, $q);
}

/* delete */
$stmt = $conn->prepare("DELETE FROM attendance WHERE attendance_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error, "error", $date, $q);

$stmt->bind_param("i", $attendance_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Attendance deleted successfully!", "success", $date, $q);
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Delete failed: " . $err, "error", $date, $q);
}
