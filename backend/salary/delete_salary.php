<?php
// backend/salary/delete_salary.php
session_start();
require_once __DIR__ . "/../../db/db_connection.php";

function back($msg, $type="error", $month_year="", $q=""){
  $url = "../../pages/salary.php?".$type."=".urlencode($msg);
  if ($month_year !== "") $url .= "&month_year=" . urlencode($month_year);
  if ($q !== "")         $url .= "&q=" . urlencode($q);
  header("Location: $url");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  back("Invalid request method.");
}

$salary_id  = (int)($_POST["salary_id"] ?? 0);
$month_year = trim($_POST["month_year"] ?? "");
$q          = trim($_POST["q"] ?? "");

if ($salary_id <= 0) {
  back("Invalid salary id.", "error", $month_year, $q);
}

/* delete */
$stmt = $conn->prepare("DELETE FROM salary_payments WHERE salary_id=?");
if (!$stmt) back("Prepare failed: " . $conn->error, "error", $month_year, $q);

$stmt->bind_param("i", $salary_id);

if ($stmt->execute()) {
  $stmt->close();
  back("Salary deleted successfully!", "success", $month_year, $q);
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Delete failed: " . $err, "error", $month_year, $q);
}
