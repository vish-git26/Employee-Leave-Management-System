<?php
/**
 * Admin — All Leave Applications
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireAdminLogin();

$leaves = $conn->query("
    SELECT l.*, e.full_name, e.employee_id AS emp_code, e.department
    FROM leaves l
    JOIN employees e ON l.employee_id = e.id
    ORDER BY l.applied_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Leaves — Admin |ACROPOLIS</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <span class="topbar-title">All Leave Applications</span>
      <a href="leave_requests.php" class="btn btn-gold btn-sm">Pending Requests</a>
    </div>
    <div class="page-content">
      <div class="page-header">
        <h2>📋 All Leave Applications</h2>
        <p>Complete history of all leave requests across the organisation.</p>
      </div>
      <div class="card">
        <div class="card-body" style="padding-bottom:0">
          <div class="filter-bar">
            <div class="search-box">
              <span class="si">🔍</span>
              <input type="text" id="tableSearch" placeholder="Search by name, type, department...">
            </div>
            <select class="filter-select" id="statusFilter">
              <option value="">All Status</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
        </div>
        <div class="table-responsive">
          <table>
            <thead>
              <tr><th>#</th><th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th>Applied</th></tr>
            </thead>
            <tbody>
              <?php $i=1; while ($row = $leaves->fetch_assoc()): ?>
              <tr class="searchable-row" data-status="<?= $row['status'] ?>">
                <td><?= $i++ ?></td>
                <td>
                  <div class="emp-name-cell">
                    <div class="emp-mini-avatar"><?= strtoupper(substr($row['full_name'],0,1)) ?></div>
                    <div class="emp-mini-info">
                      <div class="emp-mini-name"><?= htmlspecialchars($row['full_name']) ?></div>
                      <div class="emp-mini-id"><?= htmlspecialchars($row['emp_code']) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= ucfirst($row['leave_type']) ?></td>
                <td><?= formatDate($row['from_date']) ?></td>
                <td><?= formatDate($row['to_date']) ?></td>
                <td><?= $row['total_days'] ?></td>
                <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($row['reason']) ?>">
                  <?= htmlspecialchars(substr($row['reason'],0,40)) . (strlen($row['reason'])>40?'…':'') ?>
                </td>
                <td><?= getStatusBadge($row['status']) ?></td>
                <td><?= formatDate($row['applied_at']) ?></td>
              </tr>
              <?php endwhile; ?>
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
