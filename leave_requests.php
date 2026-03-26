<?php
/**
 * Admin — Leave Requests (Approve / Reject)
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireAdminLogin();

// Handle approval/rejection action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $leave_id = (int)$_POST['leave_id'];
    $action   = sanitize($conn, $_POST['action']);
    $comment  = sanitize($conn, $_POST['admin_comment'] ?? '');

    if (in_array($action, ['approved', 'rejected'])) {
        // Fetch leave details for balance deduction
        $lv = $conn->prepare("SELECT * FROM leaves WHERE id = ?");
        $lv->bind_param("i", $leave_id);
        $lv->execute();
        $leave_data = $lv->get_result()->fetch_assoc();
        $lv->close();

        // Update leave status
        $stmt = $conn->prepare("UPDATE leaves SET status = ?, admin_comment = ? WHERE id = ?");
        $stmt->bind_param("ssi", $action, $comment, $leave_id);
        $stmt->execute();
        $stmt->close();

        // If approved, deduct leave balance
        if ($action === 'approved' && $leave_data) {
            $days    = $leave_data['total_days'];
            $emp_id  = $leave_data['employee_id'];
            $ltype   = $leave_data['leave_type'];
            $col_map = ['annual'=>'annual_leave_balance','sick'=>'sick_leave_balance','casual'=>'casual_leave_balance'];
            if (isset($col_map[$ltype])) {
                $col = $col_map[$ltype];
                $conn->query("UPDATE employees SET $col = GREATEST($col - $days, 0) WHERE id = $emp_id");
            }
            // Add notification
            $msg = "Your {$ltype} leave request from " . formatDate($leave_data['from_date']) . " to " . formatDate($leave_data['to_date']) . " has been APPROVED! 🎉";
            $notif = $conn->prepare("INSERT INTO notifications (employee_id, message) VALUES (?,?)");
            $notif->bind_param("is", $emp_id, $msg);
            $notif->execute(); $notif->close();
        } elseif ($action === 'rejected' && $leave_data) {
            $msg = "Your " . $leave_data['leave_type'] . " leave request has been REJECTED. " . ($comment ? "Reason: $comment" : "");
            $notif = $conn->prepare("INSERT INTO notifications (employee_id, message) VALUES (?,?)");
            $notif->bind_param("is", $leave_data['employee_id'], $msg);
            $notif->execute(); $notif->close();
        }

        setFlash('success', '✅ Leave request ' . $action . ' successfully.');
        header("Location: leave_requests.php"); exit();
    }
}

// Fetch all PENDING requests
$leaves = $conn->query("
    SELECT l.*, e.full_name, e.employee_id AS emp_code, e.department, e.email
    FROM leaves l
    JOIN employees e ON l.employee_id = e.id
    WHERE l.status = 'pending'
    ORDER BY l.applied_at ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leave Requests — Admin | LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <span class="topbar-title">Leave Requests</span>
      <a href="all_leaves.php" class="btn btn-outline btn-sm">View All Leaves</a>
    </div>
    <div class="page-content">
      <?php $flash = getFlash(); if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h2>📥 Pending Leave Requests</h2>
        <p>Review and act on employee leave applications.</p>
      </div>

      <?php if ($leaves->num_rows === 0): ?>
        <div class="card">
          <div class="empty-state">
            <div class="empty-icon">🎉</div>
            <h4>All Caught Up!</h4>
            <p>No pending leave requests at the moment.</p>
          </div>
        </div>
      <?php else: ?>
        <?php while ($row = $leaves->fetch_assoc()): ?>
        <div class="card mb-2" style="margin-bottom:1.25rem;">
          <div class="card-header">
            <div class="d-flex align-center gap-2">
              <div class="emp-mini-avatar"><?= strtoupper(substr($row['full_name'],0,1)) ?></div>
              <div>
                <div class="fw-600"><?= htmlspecialchars($row['full_name']) ?>
                  <span class="text-muted" style="font-weight:400;font-size:.85rem;"> · <?= htmlspecialchars($row['emp_code']) ?></span>
                </div>
                <div class="text-muted" style="font-size:.8rem;"><?= htmlspecialchars($row['department']) ?> · <?= htmlspecialchars($row['email']) ?></div>
              </div>
            </div>
            <?= getStatusBadge($row['status']) ?>
          </div>
          <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:1.25rem;">
              <div>
                <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;font-weight:700;letter-spacing:.05em">Leave Type</div>
                <div class="fw-600 mt-1"><?= ucfirst($row['leave_type']) ?> Leave</div>
              </div>
              <div>
                <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;font-weight:700;letter-spacing:.05em">From</div>
                <div class="fw-600 mt-1"><?= formatDate($row['from_date']) ?></div>
              </div>
              <div>
                <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;font-weight:700;letter-spacing:.05em">To</div>
                <div class="fw-600 mt-1"><?= formatDate($row['to_date']) ?></div>
              </div>
              <div>
                <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;font-weight:700;letter-spacing:.05em">Duration</div>
                <div class="fw-600 mt-1"><?= $row['total_days'] ?> Day(s)</div>
              </div>
              <div>
                <div class="text-muted" style="font-size:.75rem;text-transform:uppercase;font-weight:700;letter-spacing:.05em">Applied On</div>
                <div class="fw-600 mt-1"><?= formatDate($row['applied_at']) ?></div>
              </div>
            </div>
            <div class="mb-2">
              <div class="text-muted" style="font-size:.8rem;font-weight:600;margin-bottom:.3rem;">REASON</div>
              <div style="background:var(--off-white);padding:.75rem 1rem;border-radius:var(--radius);border:1px solid var(--gray-200);font-size:.9rem;"><?= htmlspecialchars($row['reason']) ?></div>
            </div>
            <!-- Action Form -->
            <form method="POST" style="margin-top:1rem;">
              <input type="hidden" name="leave_id" value="<?= $row['id'] ?>">
              <div class="form-group">
                <label style="font-size:.8rem;color:var(--gray-600);font-weight:600;">Admin Comment (Optional)</label>
                <textarea name="admin_comment" class="form-control" rows="2" placeholder="Add a comment for the employee..."></textarea>
              </div>
              <div class="d-flex gap-2">
                <button type="submit" name="action" value="approved" class="btn btn-success">✅ Approve</button>
                <button type="submit" name="action" value="rejected" class="btn btn-danger">❌ Reject</button>
              </div>
            </form>
          </div>
        </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
