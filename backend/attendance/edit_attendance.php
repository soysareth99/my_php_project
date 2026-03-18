<?php
// backend/attendance/edit_attendance.php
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

$attendance_id    = (int)($_POST["attendance_id"] ?? 0);
$attendance_date  = trim($_POST["attendance_date"] ?? "");
$check_in         = trim($_POST["check_in"] ?? "");
$check_out        = trim($_POST["check_out"] ?? "");
$status           = trim($_POST["status"] ?? "Present");

$return_date = trim($_POST["return_date"] ?? $attendance_date);
$return_q    = trim($_POST["return_q"] ?? "");

/* validate */
if ($attendance_id <= 0) back("Invalid attendance id.", "error", $return_date, $return_q);
if ($attendance_date === "") back("Attendance date is required.", "error", $return_date, $return_q);

$allowed = ["Present","Late","Absent"];
if (!in_array($status, $allowed, true)) $status = "Present";

$check_in  = ($check_in === "") ? null : $check_in;
$check_out = ($check_out === "") ? null : $check_out;

/* get employee_id for safety + check duplicate date */
$stmtGet = $conn->prepare("SELECT employee_id FROM attendance WHERE attendance_id=? LIMIT 1");
if (!$stmtGet) back("Prepare failed: " . $conn->error, "error", $return_date, $return_q);
$stmtGet->bind_param("i", $attendance_id);
$stmtGet->execute();
$row = $stmtGet->get_result()->fetch_assoc();
$stmtGet->close();

if (!$row) back("Attendance record not found.", "error", $return_date, $return_q);

$employee_id = (int)$row["employee_id"];

/* prevent duplicate (same employee + date, but other record) */
$chk = $conn->prepare("
  SELECT attendance_id
  FROM attendance
  WHERE employee_id=? AND attendance_date=? AND attendance_id<>?
  LIMIT 1
");
if (!$chk) back("Prepare failed: " . $conn->error, "error", $return_date, $return_q);
$chk->bind_param("isi", $employee_id, $attendance_date, $attendance_id);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();

if ($exists) {
  back("Duplicate attendance found for this employee on $attendance_date.", "error", $return_date, $return_q);
}

/* update */
$stmt = $conn->prepare("
  UPDATE attendance
  SET attendance_date=?, check_in=?, check_out=?, status=?
  WHERE attendance_id=?
");
if (!$stmt) back("Prepare failed: " . $conn->error, "error", $return_date, $return_q);

$stmt->bind_param("ssssi", $attendance_date, $check_in, $check_out, $status, $attendance_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Attendance updated successfully!", "success", $return_date, $return_q);
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Update failed: " . $err, "error", $return_date, $return_q);
}
