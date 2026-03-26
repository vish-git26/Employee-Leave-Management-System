<?php
/**
 * Employee — My Leave Applications
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireEmployeeLogin();

$emp_id = $_SESSION['employee_id'];

// Fetch all leaves for this employee
$leaves = $conn->query("
    SELECT * FROM leaves
    WHERE employee_id = $emp_id
    ORDER BY applied_at DESC
");

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Applications —ACROPOLIS</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">

    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">☰</button>
        <span class="topbar-title">My Applications</span>
      </div>
      <a href="apply_leave.php" class="btn btn-gold btn-sm">+ Apply Leave</a>
    </div>

    <div class="page-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h2>📋 My Leave Applications</h2>
        <p>View all your past and pending leave requests.</p>
      </div>

      <div class="card">
        <div class="card-body" style="padding-bottom:0">
          <div class="filter-bar">
            <div class="search-box">
              <span class="si">🔍</span>
              <input type="text" id="tableSearch" placeholder="Search by type, reason...">
            </div>
            <select class="filter-select" id="statusFilter">
              <option value="">All Status</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
        </div>

        <?php if ($leaves->num_rows === 0): ?>
          <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h4>No Applications Yet</h4>
            <p>You haven't applied for any leave yet.</p>
            <a href="apply_leave.php" class="btn btn-primary mt-2" style="margin-top:1rem">📝 Apply for Leave</a>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Leave Type</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Days</th>
                  <th>Reason</th>
                  <th>Status</th>
                  <th>Admin Comment</th>
                  <th>Applied On</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 1; while ($row = $leaves->fetch_assoc()): ?>
                <tr class="searchable-row" data-status="<?= $row['status'] ?>">
                  <td><?= $i++ ?></td>
                  <td>
                    <?php
                      $icons = ['annual'=>'🗓️','sick'=>'🤒','casual'=>'☕','maternity'=>'👶','paternity'=>'👨‍👧','unpaid'=>'💸'];
                      echo ($icons[$row['leave_type']] ?? '📋') . ' ' . ucfirst($row['leave_type']);
                    ?>
                  </td>
                  <td><?= formatDate($row['from_date']) ?></td>
                  <td><?= formatDate($row['to_date']) ?></td>
                  <td><strong><?= $row['total_days'] ?></strong></td>
                  <td style="max-width:180px;">
                    <span title="<?= htmlspecialchars($row['reason']) ?>">
                      <?= htmlspecialchars(strlen($row['reason']) > 45 ? substr($row['reason'],0,45).'…' : $row['reason']) ?>
                    </span>
                  </td>
                  <td><?= getStatusBadge($row['status']) ?></td>
                  <td style="font-size:.8rem;color:var(--gray-600);">
                    <?= $row['admin_comment'] ? htmlspecialchars($row['admin_comment']) : '<span class="text-muted">—</span>' ?>
                  </td>
                  <td style="font-size:.82rem;"><?= formatDate($row['applied_at']) ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
            <div id="noSearchResult" style="display:none;text-align:center;padding:1.5rem;color:var(--gray-400);">No matching records found.</div>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
