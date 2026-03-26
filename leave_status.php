<?php
/**
 * Employee — Leave Status Tracker
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireEmployeeLogin();

$emp_id = $_SESSION['employee_id'];

// Stats
$total    = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id")->fetch_assoc()['c'];
$pending  = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id AND status='pending'")->fetch_assoc()['c'];
$approved = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id AND status='approved'")->fetch_assoc()['c'];
$rejected = $conn->query("SELECT COUNT(*) as c FROM leaves WHERE employee_id=$emp_id AND status='rejected'")->fetch_assoc()['c'];

// All leaves with details
$leaves = $conn->query("SELECT * FROM leaves WHERE employee_id=$emp_id ORDER BY applied_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leave Status — LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .timeline { position:relative; padding-left:2.5rem; }
    .timeline::before { content:''; position:absolute; left:.85rem; top:0; bottom:0; width:2px; background:var(--gray-200); }
    .timeline-item { position:relative; margin-bottom:1.5rem; }
    .timeline-dot {
      position:absolute; left:-1.85rem; top:.3rem;
      width:18px; height:18px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      font-size:.65rem; font-weight:800; border:2px solid var(--white);
      box-shadow: 0 0 0 2px var(--gray-200);
    }
    .dot-pending  { background:var(--warning); color:var(--white); box-shadow:0 0 0 2px var(--warning-bg); }
    .dot-approved { background:var(--success); color:var(--white); box-shadow:0 0 0 2px var(--success-bg); }
    .dot-rejected { background:var(--danger);  color:var(--white); box-shadow:0 0 0 2px var(--danger-bg);  }
    .timeline-card {
      background:var(--white); border-radius:var(--radius); border:1px solid var(--gray-200);
      padding:1rem 1.25rem; box-shadow:var(--shadow-sm);
    }
    .timeline-card:hover { box-shadow:var(--shadow); }
    .tl-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:.5rem; }
    .tl-type { font-weight:700; color:var(--navy); font-size:.95rem; }
    .tl-dates { font-size:.82rem; color:var(--gray-600); margin-bottom:.35rem; }
    .tl-reason { font-size:.82rem; color:var(--gray-400); }
    .tl-comment { font-size:.8rem; color:var(--info); background:var(--info-bg); border-radius:var(--radius-sm); padding:.4rem .7rem; margin-top:.5rem; }
  </style>
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">

    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">☰</button>
        <span class="topbar-title">Leave Status</span>
      </div>
      <a href="apply_leave.php" class="btn btn-gold btn-sm">+ Apply Leave</a>
    </div>

    <div class="page-content">
      <div class="page-header">
        <h2>📊 Leave Status Overview</h2>
        <p>Track the status of all your leave applications.</p>
      </div>

      <!-- Summary Stat Cards -->
      <div class="stats-grid" style="margin-bottom:2rem;">
        <div class="stat-card">
          <div class="stat-icon blue">📋</div>
          <div class="stat-body">
            <div class="stat-label">Total Applied</div>
            <div class="stat-value"><?= $total ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon gold">⏳</div>
          <div class="stat-body">
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $pending ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green">✅</div>
          <div class="stat-body">
            <div class="stat-label">Approved</div>
            <div class="stat-value"><?= $approved ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red">❌</div>
          <div class="stat-body">
            <div class="stat-label">Rejected</div>
            <div class="stat-value"><?= $rejected ?></div>
          </div>
        </div>
      </div>

      <!-- Timeline -->
      <div class="card">
        <div class="card-header">
          <h3>🕐 Application Timeline</h3>
        </div>
        <div class="card-body">
          <?php if ($leaves->num_rows === 0): ?>
            <div class="empty-state">
              <div class="empty-icon">📭</div>
              <h4>No Applications</h4>
              <p>You haven't applied for leave yet.</p>
              <a href="apply_leave.php" class="btn btn-primary" style="margin-top:1rem">Apply Now</a>
            </div>
          <?php else: ?>
            <div class="timeline">
              <?php while ($row = $leaves->fetch_assoc()):
                $icons = ['annual'=>'🗓️','sick'=>'🤒','casual'=>'☕','maternity'=>'👶','paternity'=>'👨‍👧','unpaid'=>'💸'];
                $icon = $icons[$row['leave_type']] ?? '📋';
              ?>
              <div class="timeline-item">
                <div class="timeline-dot dot-<?= $row['status'] ?>">
                  <?= $row['status']==='approved' ? '✓' : ($row['status']==='rejected' ? '✗' : '?') ?>
                </div>
                <div class="timeline-card">
                  <div class="tl-header">
                    <span class="tl-type"><?= $icon ?> <?= ucfirst($row['leave_type']) ?> Leave — <?= $row['total_days'] ?> Day(s)</span>
                    <?= getStatusBadge($row['status']) ?>
                  </div>
                  <div class="tl-dates">
                    📅 <?= formatDate($row['from_date']) ?> → <?= formatDate($row['to_date']) ?>
                    <span style="margin-left:.75rem;color:var(--gray-400);">Applied: <?= formatDate($row['applied_at']) ?></span>
                  </div>
                  <div class="tl-reason">💬 <?= htmlspecialchars($row['reason']) ?></div>
                  <?php if ($row['admin_comment']): ?>
                    <div class="tl-comment">🗨️ Admin: <?= htmlspecialchars($row['admin_comment']) ?></div>
                  <?php endif; ?>
                </div>
              </div>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
