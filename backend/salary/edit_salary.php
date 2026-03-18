
<?php
// backend/salary/edit_salary.php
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

$salary_id   = (int)($_POST["salary_id"] ?? 0);
$employee_id = (int)($_POST["employee_id"] ?? 0);

$month_year   = trim($_POST["month_year"] ?? "");
$basic_salary = trim($_POST["basic_salary"] ?? "");
$bonus        = trim($_POST["bonus"] ?? "0");
$deduction    = trim($_POST["deduction"] ?? "0");
$paid_date    = trim($_POST["paid_date"] ?? "");

$return_month_year = trim($_POST["return_month_year"] ?? $month_year);
$return_q          = trim($_POST["return_q"] ?? "");

/* validate */
if ($salary_id <= 0) back("Invalid salary id.", "error", $return_month_year, $return_q);
if ($employee_id <= 0) back("Please select employee.", "error", $return_month_year, $return_q);

if (!preg_match('/^\d{4}-\d{2}$/', $month_year)) {
  back("Month-Year format must be YYYY-MM.", "error", $return_month_year, $return_q);
}

if ($basic_salary === "" || !is_numeric($basic_salary) || (float)$basic_salary < 0) {
  back("Basic salary must be a valid number.", "error", $return_month_year, $return_q);
}
if ($bonus === "" || !is_numeric($bonus) || (float)$bonus < 0) {
  back("Bonus must be a valid number.", "error", $return_month_year, $return_q);
}
if ($deduction === "" || !is_numeric($deduction) || (float)$deduction < 0) {
  back("Deduction must be a valid number.", "error", $return_month_year, $return_q);
}

$basic_salary = (float)$basic_salary;
$bonus        = (float)$bonus;
$deduction    = (float)$deduction;

$paid_date = ($paid_date === "") ? null : $paid_date;

/* calc net on server */
$net_salary = $basic_salary + $bonus - $deduction;
if ($net_salary < 0) $net_salary = 0;

/* prevent duplicate (same employee + month_year, ignore same salary_id) */
$chk = $conn->prepare("
  SELECT salary_id
  FROM salary_payments
  WHERE employee_id=? AND month_year=? AND salary_id<>?
  LIMIT 1
");
if (!$chk) back("Prepare failed: " . $conn->error, "error", $return_month_year, $return_q);
$chk->bind_param("isi", $employee_id, $month_year, $salary_id);
$chk->execute();
$exists = $chk->get_result()->fetch_assoc();
$chk->close();

if ($exists) {
  back("Duplicate salary record exists for this employee in $month_year.", "error", $return_month_year, $return_q);
}

/* update */
$stmt = $conn->prepare("
  UPDATE salary_payments
  SET employee_id=?, month_year=?, basic_salary=?, bonus=?, deduction=?, net_salary=?, paid_date=?
  WHERE salary_id=?
");
if (!$stmt) back("Prepare failed: " . $conn->error, "error", $return_month_year, $return_q);

$stmt->bind_param(
  "isddddsi",
  $employee_id,
  $month_year,
  $basic_salary,
  $bonus,
  $deduction,
  $net_salary,
  $paid_date,
  $salary_id
);

if ($stmt->execute()) {
  $stmt->close();
  back("Salary updated successfully!", "success", $return_month_year, $return_q);
} else {
  $err = $stmt->error;
  $stmt->close();
  back("Update failed: " . $err, "error", $return_month_year, $return_q);
}
