<?php
/**
 * Admin — Add Employee
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireAdminLogin();

$errors = [];
$success = '';
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $full_name   = sanitize($conn, $_POST['full_name'] ?? '');
    $email       = sanitize($conn, $_POST['email'] ?? '');
    $phone       = sanitize($conn, $_POST['phone'] ?? '');
    $department  = sanitize($conn, $_POST['department'] ?? '');
    $position    = sanitize($conn, $_POST['position'] ?? '');
    $password    = $_POST['password'] ?? '';
    $join_date   = sanitize($conn, $_POST['join_date'] ?? '');
    $status      = sanitize($conn, $_POST['status'] ?? 'active');
    $annual_lb   = (int)($_POST['annual_leave_balance'] ?? 12);
    $sick_lb     = (int)($_POST['sick_leave_balance'] ?? 8);
    $casual_lb   = (int)($_POST['casual_leave_balance'] ?? 6);
    $data = compact('full_name','email','phone','department','position','join_date','status','annual_lb','sick_lb','casual_lb');

    // ── PHP Backend Validation ──
    if (empty($full_name))  $errors[] = 'Full name is required.';
    if (empty($email))      $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if (empty($department)) $errors[] = 'Department is required.';
    if (empty($position))   $errors[] = 'Position is required.';
    if (empty($join_date))  $errors[] = 'Join date is required.';
    if (empty($password))   $errors[] = 'Password is required.';
    elseif (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    // Check duplicate email
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM employees WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'An employee with this email already exists.';
        }
        $check->close();
    }

    if (empty($errors)) {
        // Generate employee ID: EMP + year + random
        $emp_id = 'EMP' . date('Y') . rand(100,999);
        $hashed_pw = md5($password);

        $stmt = $conn->prepare("INSERT INTO employees (employee_id, full_name, email, phone, department, position, password, join_date, status, annual_leave_balance, sick_leave_balance, casual_leave_balance) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssssii", $emp_id, $full_name, $email, $phone, $department, $position, $hashed_pw, $join_date, $status, $annual_lb, $sick_lb, $casual_lb);

        if ($stmt->execute()) {
            setFlash('success', '✅ Employee ' . $full_name . ' added successfully! ID: ' . $emp_id);
            header("Location: employees.php"); exit();
        } else {
            $errors[] = 'Database error. Please try again.';
        }
        $stmt->close();
    }
}

$departments = ['Information Technology','Human Resources','Finance','Marketing','Operations','Sales','Administration','Customer Support','Legal','Research & Development'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Employee — Admin | ACROPOLIS</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <span class="topbar-title">Add Employee</span>
      <a href="employees.php" class="btn btn-outline btn-sm">← Back to Employees</a>
    </div>
    <div class="page-content">
      <div class="page-header">
        <div class="breadcrumb"><a href="dashboard.php">Dashboard</a> › <a href="employees.php">Employees</a> › <span>Add New</span></div>
        <h2>➕ Add New Employee</h2>
        <p>Fill in the details below to register a new employee.</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <div><strong>⚠️ Please fix the following errors:</strong><br>
          <?php foreach ($errors as $err): ?>
            <div>• <?= htmlspecialchars($err) ?></div>
          <?php endforeach; ?></div>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header"><h3>Employee Information</h3></div>
        <div class="card-body">
          <form method="POST" id="employeeForm" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label>Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control"
                       placeholder="e.g. Rahul Sharma"
                       value="<?= htmlspecialchars($data['full_name'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label>Email Address *</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="employee@company.com"
                       value="<?= htmlspecialchars($data['email'] ?? '') ?>" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control"
                       placeholder="e.g. 9876543210"
                       value="<?= htmlspecialchars($data['phone'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Department *</label>
                <select id="department" name="department" class="form-control">
                  <option value="">-- Select Department --</option>
                  <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept ?>" <?= ($data['department']??'')===$dept?'selected':'' ?>><?= $dept ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Position / Designation *</label>
                <input type="text" id="position" name="position" class="form-control"
                       placeholder="e.g. Software Developer"
                       value="<?= htmlspecialchars($data['position'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label>Join Date *</label>
                <input type="date" id="join_date" name="join_date" class="form-control"
                       value="<?= htmlspecialchars($data['join_date'] ?? '') ?>" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Password *</label>
                <div style="position:relative;display:flex;align-items:center;">
                  <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" style="padding-right:2.8rem">
                  <button type="button" class="pwd-toggle" style="position:absolute;right:.8rem;background:none;border:none;font-size:1rem;cursor:pointer;">👁️</button>
                </div>
                <div class="form-hint">Employee will use this password to login.</div>
              </div>
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                  <option value="active" <?= ($data['status']??'active')==='active'?'selected':'' ?>>Active</option>
                  <option value="inactive" <?= ($data['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
                </select>
              </div>
            </div>
            <div class="divider"></div>
            <h4 class="mb-2 text-navy font-display">Leave Balance Settings</h4>
            <div class="form-row triple">
              <div class="form-group">
                <label>Annual Leave (days)</label>
                <input type="number" name="annual_leave_balance" class="form-control" value="<?= $data['annual_lb'] ?? 12 ?>" min="0" max="365">
              </div>
              <div class="form-group">
                <label>Sick Leave (days)</label>
                <input type="number" name="sick_leave_balance" class="form-control" value="<?= $data['sick_lb'] ?? 8 ?>" min="0" max="365">
              </div>
              <div class="form-group">
                <label>Casual Leave (days)</label>
                <input type="number" name="casual_leave_balance" class="form-control" value="<?= $data['casual_lb'] ?? 6 ?>" min="0" max="365">
              </div>
            </div>
            <div class="d-flex gap-2 mt-3">
              <button type="submit" class="btn btn-primary btn-lg">✅ Add Employee</button>
              <a href="employees.php" class="btn btn-outline btn-lg">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
