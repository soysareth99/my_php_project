<?php
session_start();

/* -------------------------
   CONFIG (fixed login)
--------------------------*/
$CORRECT_USERNAME = "admin";
$CORRECT_PASSWORD = "admin";

$error = "";

/* -------------------------
   Handle Login
--------------------------*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"] ?? "");
  $password = trim($_POST["password"] ?? "");

  if ($username === $CORRECT_USERNAME && $password === $CORRECT_PASSWORD) {
    // Login success
    $_SESSION["logged_in"] = true;
    $_SESSION["username"] = $username;

    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid username or password!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body{
      min-height:100vh;
      background:linear-gradient(135deg,#0f172a,#020617);
      display:flex;
      align-items:center;
      justify-content:center;
      color:#e5e7eb;
    }
    .login-card{
      width:100%;
      max-width:380px;
      background:#020617;
      border-radius:16px;
      border:1px solid rgba(255,255,255,.08);
      box-shadow:0 25px 60px rgba(0,0,0,.45);
    }
    .login-card .card-header{
      background:transparent;
      border-bottom:1px solid rgba(255,255,255,.08);
      text-align:center;
      padding:1.2rem;
    }
    .login-card .card-header i{
      font-size:36px;
      color:#38bdf8;
    }
    .login-card .card-body{
      padding:1.5rem;
    }
    .form-control{
      background:#020617;
      border:1px solid rgba(255,255,255,.15);
      color:#e5e7eb;
    }
    .form-control:focus{
      background:#020617;
      color:#fff;
      border-color:#38bdf8;
      box-shadow:none;
    }
    .btn-primary{
      background:#38bdf8;
      border:none;
      color:#020617;
      font-weight:600;
    }
    .btn-primary:hover{
      background:#0ea5e9;
    }
    .hint{
      font-size:12px;
      opacity:.65;
      text-align:center;
      margin-top:10px;
    }
  </style>
</head>

<body>

<div class="card login-card">
  <div class="card-header">
    <i class="bi bi-shield-lock"></i>
    <div class="fw-bold mt-2">Admin Login</div>
  </div>

  <div class="card-body">
    <?php if ($error): ?>
      <div class="alert alert-danger py-2 small">
        <i class="bi bi-exclamation-triangle me-1"></i><?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text"
               name="username"
               class="form-control"
               required
               autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password"
               name="password"
               class="form-control"
               required>
      </div>

      <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-box-arrow-in-right me-1"></i> Login
      </button>
    </form>

    <div class="hint">
      Demo login → <b>admin / admin</b>
    </div>
  </div>
</div>

</body>
</html>
