<?php
// backend/attendance/add_attendance.php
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

$employee_id      = (int)($_POST["employee_id"] ?? 0);
$attendance_date  = trim($_POST["attendance_date"] ?? "");
$check_in         = trim($_POST["check_in"] ?? "");
$check_out        = trim($_POST["check_out"] ?? "");
$status           = trim($_POST["status"] ?? "Present");

$return_date = trim($_POST["return_date"] ?? $attendance_date);
$return_q    = trim($_POST["return_q"] ?? "");

/* validate */
if ($employee_id <= 0) back("Please select employee.", "error", $return_date, $return_q);
if ($attendance_date === "") back("Attendance date is required.", "error", $return_date, $return_q);

$allowed = ["Present","Late","Absent"];
if (!in_array($status, $allowed, true)) $status = "Present";

$check_in  = ($check_in === "") ? null : $check_in;
$check_out = ($check_out === "") ? null : $check_out;

/* prevent duplicate: one employee per date */
$chk = $conn->prepare("SELECT attendance_id FROM attendance WHERE employee_id=? AND attendance_date=? LIMIT 1");
if (!$chk) back("Prepare failed: " . $conn->error, "error", $return_date, $return_q);
$chk->bind_param("is", $employee_id, $attendance_date);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();

if ($exists) {
  back("This employee already has attendance on $attendance_date.", "error", $return_date, $return_q);
}

/* insert */
$stmt = $conn->prepare("
  INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, status)
  VALUES (?,?,?,?,?)
");
if (!$stmt) back("Prepare failed: " . $conn->error, "error", $return_date, $return_q);

$stmt->bind_param("issss", $employee_id, $attendance_date, $check_in, $check_out, $status);

if ($stmt->execute()) {
  $stmt->close();
  back("Attendance added successfully!", "success", $return_date, $return_q);
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Insert failed: " . $err, "error", $return_date, $return_q);
}
