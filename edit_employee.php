<?php
/**
 * Admin — Edit Employee
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireAdminLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: employees.php"); exit(); }

// Fetch employee
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$emp) { setFlash('danger','Employee not found.'); header("Location: employees.php"); exit(); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name   = sanitize($conn, $_POST['full_name'] ?? '');
    $email       = sanitize($conn, $_POST['email'] ?? '');
    $phone       = sanitize($conn, $_POST['phone'] ?? '');
    $department  = sanitize($conn, $_POST['department'] ?? '');
    $position    = sanitize($conn, $_POST['position'] ?? '');
    $join_date   = sanitize($conn, $_POST['join_date'] ?? '');
    $status      = sanitize($conn, $_POST['status'] ?? 'active');
    $annual_lb   = (int)($_POST['annual_leave_balance'] ?? 12);
    $sick_lb     = (int)($_POST['sick_leave_balance'] ?? 8);
    $casual_lb   = (int)($_POST['casual_leave_balance'] ?? 6);
    $new_password= $_POST['new_password'] ?? '';

    if (empty($full_name))  $errors[] = 'Full name is required.';
    if (empty($email))      $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if (empty($department)) $errors[] = 'Department is required.';
    if (empty($position))   $errors[] = 'Position is required.';
    if (!empty($new_password) && strlen($new_password) < 6) $errors[] = 'New password must be at least 6 characters.';

    // Check duplicate email (exclude self)
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM employees WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) $errors[] = 'Another employee already uses this email.';
        $check->close();
    }

    if (empty($errors)) {
        if (!empty($new_password)) {
            $hashed = md5($new_password);
            $stmt = $conn->prepare("UPDATE employees SET full_name=?,email=?,phone=?,department=?,position=?,join_date=?,status=?,annual_leave_balance=?,sick_leave_balance=?,casual_leave_balance=?,password=? WHERE id=?");
            $stmt->bind_param("sssssssiissi", $full_name,$email,$phone,$department,$position,$join_date,$status,$annual_lb,$sick_lb,$casual_lb,$hashed,$id);
        } else {
            $stmt = $conn->prepare("UPDATE employees SET full_name=?,email=?,phone=?,department=?,position=?,join_date=?,status=?,annual_leave_balance=?,sick_leave_balance=?,casual_leave_balance=? WHERE id=?");
           $stmt->bind_param("sssssssiiii", 
    $full_name,$email,$phone,$department,$position,
    $join_date,$status,
    $annual_lb,$sick_lb,$casual_lb,
    $id
);
        }
        if ($stmt->execute()) {
            setFlash('success','✅ Employee updated successfully.');
            header("Location: employees.php"); exit();
        } else {
            $errors[] = 'Update failed. Try again.';
        }
        $stmt->close();
        // Refresh $emp with updated values
        $emp = array_merge($emp, compact('full_name','email','phone','department','position','join_date','status'));
        $emp['annual_leave_balance'] = $annual_lb;
        $emp['sick_leave_balance']   = $sick_lb;
        $emp['casual_leave_balance'] = $casual_lb;
    }
}

$departments = ['Information Technology','Human Resources','Finance','Marketing','Operations','Sales','Administration','Customer Support','Legal','Research & Development'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Employee — Admin | LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <span class="topbar-title">Edit Employee</span>
      <a href="employees.php" class="btn btn-outline btn-sm">← Back</a>
    </div>
    <div class="page-content">
      <div class="page-header">
        <h2>✏️ Edit Employee</h2>
        <p>Update details for <strong><?= htmlspecialchars($emp['full_name']) ?></strong> (<?= htmlspecialchars($emp['employee_id']) ?>)</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $err): ?><div>• <?= htmlspecialchars($err) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form method="POST" id="employeeForm" data-mode="edit" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label>Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlspecialchars($emp['full_name']) ?>" required>
              </div>
              <div class="form-group">
                <label>Email *</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($emp['email']) ?>" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($emp['phone']) ?>">
              </div>
              <div class="form-group">
                <label>Department *</label>
                <select id="department" name="department" class="form-control">
                  <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept ?>" <?= $emp['department']===$dept?'selected':'' ?>><?= $dept ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Position *</label>
                <input type="text" id="position" name="position" class="form-control" value="<?= htmlspecialchars($emp['position']) ?>" required>
              </div>
              <div class="form-group">
                <label>Join Date *</label>
                <input type="date" id="join_date" name="join_date" class="form-control" value="<?= $emp['join_date'] ?>" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>New Password <span class="text-muted">(leave blank to keep current)</span></label>
                <div style="position:relative;display:flex;align-items:center;">
                  <input type="password" name="new_password" class="form-control" placeholder="New password (min 6 chars)" style="padding-right:2.8rem">
                  <button type="button" class="pwd-toggle" style="position:absolute;right:.8rem;background:none;border:none;font-size:1rem;cursor:pointer;">👁️</button>
                </div>
              </div>
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                  <option value="active" <?= $emp['status']==='active'?'selected':'' ?>>Active</option>
                  <option value="inactive" <?= $emp['status']==='inactive'?'selected':'' ?>>Inactive</option>
                </select>
              </div>
            </div>
            <div class="divider"></div>
            <h4 class="mb-2 text-navy font-display">Leave Balance</h4>
            <div class="form-row triple">
              <div class="form-group">
                <label>Annual Leave</label>
                <input type="number" name="annual_leave_balance" class="form-control" value="<?= $emp['annual_leave_balance'] ?>" min="0">
              </div>
              <div class="form-group">
                <label>Sick Leave</label>
                <input type="number" name="sick_leave_balance" class="form-control" value="<?= $emp['sick_leave_balance'] ?>" min="0">
              </div>
              <div class="form-group">
                <label>Casual Leave</label>
                <input type="number" name="casual_leave_balance" class="form-control" value="<?= $emp['casual_leave_balance'] ?>" min="0">
              </div>
            </div>
            <div class="d-flex gap-2 mt-3">
              <button type="submit" class="btn btn-primary btn-lg">💾 Save Changes</button>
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
