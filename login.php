<?php
/**
 * Employee Login Page
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';

if (isset($_SESSION['employee_id'])) {
    header("Location: dashboard.php"); exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $error = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (empty($password)) {
        $error = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $hashed = md5($password);
        $stmt = $conn->prepare("SELECT id, full_name, email, employee_id, department, position, status FROM employees WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $hashed);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $emp = $result->fetch_assoc();
            if ($emp['status'] !== 'active') {
                $error = 'Your account has been deactivated. Contact admin.';
            } else {
                $_SESSION['employee_id']   = $emp['id'];
                $_SESSION['employee_name'] = $emp['full_name'];
                $_SESSION['employee_email']= $emp['email'];
                $_SESSION['employee_code'] = $emp['employee_id'];
                $_SESSION['department']    = $emp['department'];
                $_SESSION['role']          = 'employee';
                header("Location: dashboard.php"); exit();
            }
        } else {
            $error = 'Invalid email or password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Login — LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-brand">
    <div class="auth-brand-inner">
      <div class="auth-logo">🏢</div>
      <h1>Employee<br>Self-Service</h1>
      <p>Apply for leave, track approvals, and manage your time-off all in one place.</p>
      <ul class="auth-features">
        <li>Apply for Leave Online</li>
        <li>Real-time Approval Status</li>
        <li>Leave Balance Tracker</li>
        <li>Full Application History</li>
      </ul>
    </div>
  </div>
  <div class="auth-form-panel">
    <div class="auth-form-box">
      <div class="breadcrumb">
        <a href="../index.php">Home</a> › <span>Employee Login</span>
      </div>
      <h2>Employee Login</h2>
      <p class="auth-subtitle">Sign in with your company email and password</p>

      <?php if ($error): ?>
        <div class="alert alert-danger">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" id="empLoginForm" novalidate>
        <div class="form-group">
          <label for="email">Email Address</label>
          <div class="input-icon-wrap">
            <span class="icon">📧</span>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="your@company.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-icon-wrap" style="display:flex;align-items:center;">
            <span class="icon">🔒</span>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Your password" style="padding-right:2.8rem">
            <button type="button" class="pwd-toggle" style="position:absolute;right:.8rem;background:none;border:none;font-size:1rem;cursor:pointer;">👁️</button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg mt-2">
          🔐 Login
        </button>
      </form>
      <div class="divider"></div>
      <p class="text-center text-muted" style="font-size:.85rem;">
        Admin? <a href="../admin/login.php" class="text-gold fw-600">Admin Login →</a>
      </p>
      <p class="text-center mt-2" style="font-size:.78rem;color:var(--gray-400);">
        Demo: <strong>rahul@company.com</strong> / <strong>emp123</strong>
      </p>
    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
