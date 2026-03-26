<?php
/**
 * Employee Dashboard
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireEmployeeLogin();

$emp_id = $_SESSION['employee_id'];

// Fetch employee data including balances
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Leave stats
$total  = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id")->fetch_assoc()['c'];
$pending= $conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id AND status='pending'")->fetch_assoc()['c'];
$approved=$conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id AND status='approved'")->fetch_assoc()['c'];
$rejected=$conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id AND status='rejected'")->fetch_assoc()['c'];

// Recent 5 leaves
$recent = $conn->query("SELECT * FROM leaves WHERE employee_id=$emp_id ORDER BY applied_at DESC LIMIT 5");

// Unread notifications count
$unread = $conn->query("SELECT COUNT(*) as c FROM notifications WHERE employee_id=$emp_id AND is_read=0")->fetch_assoc()['c'];

// Used leave days (approved only)
$used_annual = $conn->query("SELECT COALESCE(SUM(total_days),0) as d FROM leaves WHERE employee_id=$emp_id AND leave_type='annual' AND status='approved'")->fetch_assoc()['d'];
$used_sick   = $conn->query("SELECT COALESCE(SUM(total_days),0) as d FROM leaves WHERE employee_id=$emp_id AND leave_type='sick'   AND status='approved'")->fetch_assoc()['d'];
$used_casual = $conn->query("SELECT COALESCE(SUM(total_days),0) as d FROM leaves WHERE employee_id=$emp_id AND leave_type='casual' AND status='approved'")->fetch_assoc()['d'];

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Employee | LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;display:none">☰</button>
        <span class="topbar-title">My Dashboard</span>
      </div>
      <div class="topbar-right">
        <?php if ($unread > 0): ?>
          <a href="notifications.php" class="topbar-notif">🔔<span class="notif-dot"></span></a>
        <?php endif; ?>
        <div class="topbar-user">
          <div class="t-avatar"><?= strtoupper(substr($_SESSION['employee_name']??'E',0,1)) ?></div>
          <span class="t-name"><?= htmlspecialchars(explode(' ',$_SESSION['employee_name']??'Emp')[0]) ?></span>
        </div>
      </div>
    </div>
    <div class="page-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h2>Hello, <?= htmlspecialchars(explode(' ',$emp['full_name'])[0]) ?>! 👋</h2>
        <p><?= htmlspecialchars($emp['department']) ?> · <?= htmlspecialchars($emp['position']) ?> · <?= date('l, d F Y') ?></p>
      </div>

      <!-- Leave Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon blue">📋</div>
          <div class="stat-body">
            <div class="stat-label">Total Applied</div>
            <div class="stat-value"><?= $total ?></div>
            <div class="stat-sub">All requests</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon gold">⏳</div>
          <div class="stat-body">
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $pending ?></div>
            <div class="stat-sub">Awaiting decision</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green">✅</div>
          <div class="stat-body">
            <div class="stat-label">Approved</div>
            <div class="stat-value"><?= $approved ?></div>
            <div class="stat-sub">This cycle</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red">❌</div>
          <div class="stat-body">
            <div class="stat-label">Rejected</div>
            <div class="stat-value"><?= $rejected ?></div>
            <div class="stat-sub">Not approved</div>
          </div>
        </div>
      </div>

      <!-- Leave Balance -->
      <div class="card mb-3" style="margin-bottom:1.5rem">
        <div class="card-header">
          <h3>🗓️ Leave Balance</h3>
          <a href="apply_leave.php" class="btn btn-gold btn-sm">+ Apply Leave</a>
        </div>
        <div class="card-body">
          <div class="balance-grid">
            <div class="balance-card">
              <div class="bc-label">Annual Leave</div>
              <div class="bc-numbers">
                <span class="bc-used"><?= $emp['annual_leave_balance'] ?></span>
                <span class="bc-total">/ <?= $emp['annual_leave_balance'] + $used_annual ?> days</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill fill-annual" style="width:<?= ($emp['annual_leave_balance'] + $used_annual) > 0 ? round(($emp['annual_leave_balance']/($emp['annual_leave_balance']+$used_annual))*100) : 100 ?>%"></div>
              </div>
              <div style="font-size:.78rem;color:var(--gray-400);margin-top:.4rem"><?= $used_annual ?> days used</div>
            </div>
            <div class="balance-card">
              <div class="bc-label">Sick Leave</div>
              <div class="bc-numbers">
                <span class="bc-used"><?= $emp['sick_leave_balance'] ?></span>
                <span class="bc-total">/ <?= $emp['sick_leave_balance'] + $used_sick ?> days</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill fill-sick" style="width:<?= ($emp['sick_leave_balance'] + $used_sick) > 0 ? round(($emp['sick_leave_balance']/($emp['sick_leave_balance']+$used_sick))*100) : 100 ?>%"></div>
              </div>
              <div style="font-size:.78rem;color:var(--gray-400);margin-top:.4rem"><?= $used_sick ?> days used</div>
            </div>
            <div class="balance-card">
              <div class="bc-label">Casual Leave</div>
              <div class="bc-numbers">
                <span class="bc-used"><?= $emp['casual_leave_balance'] ?></span>
                <span class="bc-total">/ <?= $emp['casual_leave_balance'] + $used_casual ?> days</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill fill-casual" style="width:<?= ($emp['casual_leave_balance'] + $used_casual) > 0 ? round(($emp['casual_leave_balance']/($emp['casual_leave_balance']+$used_casual))*100) : 100 ?>%"></div>
              </div>
              <div style="font-size:.78rem;color:var(--gray-400);margin-top:.4rem"><?= $used_casual ?> days used</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Applications -->
      <div class="card">
        <div class="card-header">
          <h3>📝 Recent Applications</h3>
          <a href="my_leaves.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-responsive">
          <table>
            <thead>
              <tr><th>Leave Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Applied On</th></tr>
            </thead>
            <tbody>
              <?php if ($recent->num_rows > 0): while ($row = $recent->fetch_assoc()): ?>
              <tr>
                <td><?= ucfirst($row['leave_type']) ?></td>
                <td><?= formatDate($row['from_date']) ?></td>
                <td><?= formatDate($row['to_date']) ?></td>
                <td><?= $row['total_days'] ?></td>
                <td><?= getStatusBadge($row['status']) ?></td>
                <td><?= formatDate($row['applied_at']) ?></td>
              </tr>
              <?php endwhile; else: ?>
              <tr><td colspan="6" class="text-center text-muted" style="padding:2rem">No applications yet. <a href="apply_leave.php">Apply now →</a></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
