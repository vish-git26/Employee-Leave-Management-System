<?php
/**
 * Employee — My Profile
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireEmployeeLogin();

$emp_id = $_SESSION['employee_id'];
$errors = [];

// Fetch latest data
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_pw  = $_POST['current_password'] ?? '';
    $new_pw      = $_POST['new_password'] ?? '';
    $confirm_pw  = $_POST['confirm_password'] ?? '';

    if (empty($current_pw)) $errors[] = 'Current password is required.';
    if (empty($new_pw))     $errors[] = 'New password is required.';
    elseif (strlen($new_pw) < 6) $errors[] = 'New password must be at least 6 characters.';
    if ($new_pw !== $confirm_pw) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        if (md5($current_pw) !== $emp['password']) {
            $errors[] = 'Current password is incorrect.';
        } else {
            $hashed = md5($new_pw);
            $upd = $conn->prepare("UPDATE employees SET password = ? WHERE id = ?");
            $upd->bind_param("si", $hashed, $emp_id);
            if ($upd->execute()) {
                setFlash('success', '✅ Password changed successfully.');
                header("Location: profile.php"); exit();
            } else {
                $errors[] = 'Failed to update password.';
            }
            $upd->close();
        }
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile — LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">☰</button>
        <span class="topbar-title">My Profile</span>
      </div>
    </div>
    <div class="page-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h2>👤 My Profile</h2>
        <p>Your account details and leave balances.</p>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

        <!-- Profile Card -->
        <div class="card">
          <div class="card-body" style="text-align:center;padding:2rem 1.5rem;">
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--navy),var(--navy-mid));display:flex;align-items:center;justify-content:center;color:var(--white);font-size:2rem;font-weight:700;margin:0 auto 1rem;">
              <?= strtoupper(substr($emp['full_name'],0,1)) ?>
            </div>
            <h3 style="font-family:var(--font-display);color:var(--navy);margin-bottom:.25rem;"><?= htmlspecialchars($emp['full_name']) ?></h3>
            <div style="color:var(--gray-400);font-size:.875rem;margin-bottom:.5rem;"><?= htmlspecialchars($emp['position']) ?></div>
            <span class="badge badge-<?= $emp['status'] ?>"><?= ucfirst($emp['status']) ?></span>
          </div>
          <div class="divider" style="margin:0"></div>
          <div class="card-body">
            <?php
              $fields = [
                ['🪪', 'Employee ID',  $emp['employee_id']],
                ['📧', 'Email',        $emp['email']],
                ['📞', 'Phone',        $emp['phone'] ?: '—'],
                ['🏢', 'Department',   $emp['department']],
                ['📅', 'Join Date',    formatDate($emp['join_date'])],
              ];
              foreach ($fields as [$icon, $label, $val]):
            ?>
            <div style="display:flex;justify-content:space-between;padding:.6rem 0;border-bottom:1px solid var(--gray-100);font-size:.875rem;">
              <span style="color:var(--gray-400);"><?= $icon ?> <?= $label ?></span>
              <span style="font-weight:500;color:var(--navy);"><?= htmlspecialchars($val) ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div>
          <!-- Leave Balance -->
          <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header"><h3>🗓️ Leave Balance</h3></div>
            <div class="card-body">
              <div style="display:flex;flex-direction:column;gap:.75rem;">
                <?php
                  $balances = [
                    ['Annual Leave',   $emp['annual_leave_balance'],  12, 'fill-annual'],
                    ['Sick Leave',     $emp['sick_leave_balance'],     8,  'fill-sick'],
                    ['Casual Leave',   $emp['casual_leave_balance'],   6,  'fill-casual'],
                  ];
                  foreach ($balances as [$label, $bal, $total, $cls]):
                    $pct = $total > 0 ? round(($bal/$total)*100) : 0;
                ?>
                <div>
                  <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:.35rem;">
                    <span style="font-weight:600;color:var(--gray-700);"><?= $label ?></span>
                    <span style="color:var(--navy);font-weight:700;"><?= $bal ?> / <?= $total ?> days</span>
                  </div>
                  <div class="progress-bar" style="height:8px;">
                    <div class="progress-fill <?= $cls ?>" style="width:<?= $pct ?>%"></div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <!-- Change Password -->
          <div class="card">
            <div class="card-header"><h3>🔐 Change Password</h3></div>
            <div class="card-body">
              <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                  <?php foreach ($errors as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
                </div>
              <?php endif; ?>
              <form method="POST" novalidate>
                <div class="form-group">
                  <label>Current Password</label>
                  <div style="position:relative;display:flex;align-items:center;">
                    <input type="password" name="current_password" class="form-control" placeholder="Your current password" style="padding-right:2.8rem">
                    <button type="button" class="pwd-toggle" style="position:absolute;right:.8rem;background:none;border:none;font-size:1rem;cursor:pointer;">👁️</button>
                  </div>
                </div>
                <div class="form-group">
                  <label>New Password</label>
                  <div style="position:relative;display:flex;align-items:center;">
                    <input type="password" name="new_password" class="form-control" placeholder="Min. 6 characters" style="padding-right:2.8rem">
                    <button type="button" class="pwd-toggle" style="position:absolute;right:.8rem;background:none;border:none;font-size:1rem;cursor:pointer;">👁️</button>
                  </div>
                </div>
                <div class="form-group">
                  <label>Confirm New Password</label>
                  <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password">
                </div>
                <button type="submit" class="btn btn-primary w-100">🔒 Update Password</button>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
