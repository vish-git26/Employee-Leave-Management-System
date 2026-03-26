<?php
/**
 * Root index — redirect to appropriate dashboard
 */
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
} elseif (isset($_SESSION['employee_id'])) {
    header("Location: employee/dashboard.php");
    exit();
} else {
    // Show landing page with login options
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ACROPOLIS — Employee Leave Management System</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { background: var(--navy); display:flex; align-items:center; justify-content:center; min-height:100vh; }
    .landing { text-align:center; padding: 2rem; }
    .landing-logo { width:90px;height:90px;background:linear-gradient(135deg,var(--gold),var(--gold-light));border-radius:22px;display:flex;align-items:center;justify-content:center;font-size:2.2rem;margin:0 auto 1.75rem;box-shadow:0 8px 32px rgba(201,168,76,.4); }
    .landing h1 { font-family:var(--font-display);color:var(--white);font-size:2.6rem;margin-bottom:.5rem; }
    .landing p { color:var(--gray-400);font-size:1.05rem;margin-bottom:2.5rem; }
    .landing-btns { display:flex;gap:1rem;justify-content:center;flex-wrap:wrap; }
    .landing-btns a { padding:.9rem 2.2rem;border-radius:var(--radius-lg);font-weight:600;font-size:1rem;transition:all .22s; }
    .btn-admin { background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--navy); }
    .btn-admin:hover { filter:brightness(1.08);transform:translateY(-2px); }
    .btn-emp { border:2px solid rgba(255,255,255,.2);color:var(--white); }
    .btn-emp:hover { background:rgba(255,255,255,.08);border-color:var(--gold); }
    .version-tag { margin-top:2rem;color:rgba(255,255,255,.2);font-size:.8rem; }
  </style>
</head>
<body>
<div class="landing">
  <div class="landing-logo">📋</div>
  <h1>ACROPOLIS</h1>
  <p>Employee Leave Management System<br>
  <div class="landing-btns">
    <a href="admin/login.php" class="btn-admin">🛡️ Admin Login</a>
    <a href="employee/login.php" class="btn-emp">👤 Employee Login</a>
  </div>
</div>
</body>
</html>
<?php } ?>
