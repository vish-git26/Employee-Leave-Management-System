<?php
/**
 * Employee — Apply for Leave
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireEmployeeLogin();

$emp_id = $_SESSION['employee_id'];
$errors = [];

// Fetch employee balances
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leave_type = sanitize($conn, $_POST['leave_type'] ?? '');
    $from_date  = sanitize($conn, $_POST['from_date']  ?? '');
    $to_date    = sanitize($conn, $_POST['to_date']    ?? '');
    $reason     = sanitize($conn, $_POST['reason']     ?? '');

    // ── PHP Backend Validation ──
    $valid_types = ['annual','sick','casual','maternity','paternity','unpaid'];
    if (empty($leave_type) || !in_array($leave_type, $valid_types))
        $errors[] = 'Please select a valid leave type.';

    if (empty($from_date))
        $errors[] = 'From date is required.';
    if (empty($to_date))
        $errors[] = 'To date is required.';

    if (!empty($from_date) && !empty($to_date)) {
        $today   = new DateTime(date('Y-m-d'));
        $from_dt = new DateTime($from_date);
        $to_dt   = new DateTime($to_date);

        // No past dates
        if ($from_dt < $today)
            $errors[] = 'From date cannot be in the past.';

        // From must be <= To
        if ($to_dt < $from_dt)
            $errors[] = '"To Date" cannot be earlier than "From Date".';
    }

    if (empty($reason) || strlen(trim($reason)) < 5)
        $errors[] = 'Please provide a reason (minimum 5 characters).';

    // Check leave balance for annual/sick/casual
    if (empty($errors)) {
        $total_days = calculateDays($from_date, $to_date);
        $balance_map = [
            'annual'  => $emp['annual_leave_balance'],
            'sick'    => $emp['sick_leave_balance'],
            'casual'  => $emp['casual_leave_balance'],
        ];
        if (isset($balance_map[$leave_type]) && $total_days > $balance_map[$leave_type]) {
            $errors[] = "Insufficient {$leave_type} leave balance. Available: {$balance_map[$leave_type]} days, Requested: {$total_days} days.";
        }

        // Check for overlapping leave
        $overlap = $conn->prepare("
            SELECT id FROM leaves
            WHERE employee_id = ? AND status != 'rejected'
            AND (from_date <= ? AND to_date >= ?)
        ");
        $overlap->bind_param("iss", $emp_id, $to_date, $from_date);
        $overlap->execute();
        if ($overlap->get_result()->num_rows > 0)
            $errors[] = 'You already have a leave request for overlapping dates.';
        $overlap->close();
    }

    if (empty($errors)) {
        $total_days = calculateDays($from_date, $to_date);
        $stmt = $conn->prepare("INSERT INTO leaves (employee_id, leave_type, from_date, to_date, total_days, reason) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("isssss", $emp_id, $leave_type, $from_date, $to_date, $total_days, $reason);

        if ($stmt->execute()) {
            // Add notification to self
            $msg = "Your " . ucfirst($leave_type) . " leave request for " . formatDate($from_date) . " to " . formatDate($to_date) . " has been submitted and is pending approval.";
            $notif = $conn->prepare("INSERT INTO notifications (employee_id, message) VALUES (?,?)");
            $notif->bind_param("is", $emp_id, $msg);
            $notif->execute(); $notif->close();

            setFlash('success', '✅ Leave application submitted successfully! You will be notified once it is reviewed.');
            header("Location: my_leaves.php"); exit();
        } else {
            $errors[] = 'Failed to submit application. Please try again.';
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
  <title>Apply for Leave — LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">

    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">☰</button>
        <span class="topbar-title">Apply for Leave</span>
      </div>
      <a href="my_leaves.php" class="btn btn-outline btn-sm">← My Applications</a>
    </div>

    <div class="page-content">
      <div class="page-header">
        <div class="breadcrumb">
          <a href="dashboard.php">Dashboard</a> › <span>Apply for Leave</span>
        </div>
        <h2>📝 Apply for Leave</h2>
        <p>Fill in the form below to submit your leave request.</p>
      </div>

      <!-- Balance Cards -->
      <div class="balance-grid mb-3" style="margin-bottom:1.5rem;">
        <div class="balance-card">
          <div class="bc-label">Annual Leave</div>
          <div class="bc-numbers">
            <span class="bc-used" style="font-size:1.6rem;"><?= $emp['annual_leave_balance'] ?></span>
            <span class="bc-total">days left</span>
          </div>
          <div class="progress-bar"><div class="progress-fill fill-annual" style="width:<?= min(100, ($emp['annual_leave_balance']/12)*100) ?>%"></div></div>
        </div>
        <div class="balance-card">
          <div class="bc-label">Sick Leave</div>
          <div class="bc-numbers">
            <span class="bc-used" style="font-size:1.6rem;"><?= $emp['sick_leave_balance'] ?></span>
            <span class="bc-total">days left</span>
          </div>
          <div class="progress-bar"><div class="progress-fill fill-sick" style="width:<?= min(100, ($emp['sick_leave_balance']/8)*100) ?>%"></div></div>
        </div>
        <div class="balance-card">
          <div class="bc-label">Casual Leave</div>
          <div class="bc-numbers">
            <span class="bc-used" style="font-size:1.6rem;"><?= $emp['casual_leave_balance'] ?></span>
            <span class="bc-total">days left</span>
          </div>
          <div class="progress-bar"><div class="progress-fill fill-casual" style="width:<?= min(100, ($emp['casual_leave_balance']/6)*100) ?>%"></div></div>
        </div>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <div>
            <strong>⚠️ Please fix the following:</strong><br>
            <?php foreach ($errors as $e): ?>
              <div style="margin-top:.3rem;">• <?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header">
          <h3>Leave Application Form</h3>
          <span id="totalDays" style="background:var(--gold-pale);color:var(--warning);font-size:.875rem;font-weight:700;padding:.3rem .8rem;border-radius:20px;"></span>
        </div>
        <div class="card-body">
          <form method="POST" id="leaveForm" novalidate>

            <div class="form-group">
              <label for="leave_type">Leave Type *</label>
              <select id="leave_type" name="leave_type" class="form-control">
                <option value="">-- Select Leave Type --</option>
                <option value="annual"    <?= ($_POST['leave_type']??'')==='annual'   ?'selected':'' ?>>🗓️ Annual Leave   (<?= $emp['annual_leave_balance'] ?> days available)</option>
                <option value="sick"      <?= ($_POST['leave_type']??'')==='sick'     ?'selected':'' ?>>🤒 Sick Leave     (<?= $emp['sick_leave_balance'] ?> days available)</option>
                <option value="casual"    <?= ($_POST['leave_type']??'')==='casual'   ?'selected':'' ?>>☕ Casual Leave   (<?= $emp['casual_leave_balance'] ?> days available)</option>
                <option value="maternity" <?= ($_POST['leave_type']??'')==='maternity'?'selected':'' ?>>👶 Maternity Leave</option>
                <option value="paternity" <?= ($_POST['leave_type']??'')==='paternity'?'selected':'' ?>>👨‍👧 Paternity Leave</option>
                <option value="unpaid"    <?= ($_POST['leave_type']??'')==='unpaid'   ?'selected':'' ?>>💸 Unpaid Leave</option>
              </select>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="from_date">From Date *</label>
                <input type="date" id="from_date" name="from_date" class="form-control"
                       value="<?= htmlspecialchars($_POST['from_date'] ?? '') ?>">
                <div class="form-hint">⚠️ Past dates are not allowed.</div>
              </div>
              <div class="form-group">
                <label for="to_date">To Date *</label>
                <input type="date" id="to_date" name="to_date" class="form-control"
                       value="<?= htmlspecialchars($_POST['to_date'] ?? '') ?>">
                <div class="form-hint">Must be on or after From Date.</div>
              </div>
            </div>

            <div class="form-group">
              <label for="reason">Reason for Leave *</label>
              <textarea id="reason" name="reason" class="form-control" rows="4"
                        placeholder="Please describe the reason for your leave request (minimum 5 characters)..."><?= htmlspecialchars($_POST['reason'] ?? '') ?></textarea>
            </div>

            <div style="background:var(--info-bg);border:1px solid #b3d8f5;border-radius:var(--radius);padding:.875rem 1rem;margin-bottom:1.25rem;font-size:.875rem;color:var(--info);">
              ℹ️ <strong>Note:</strong> Your application will be reviewed by the administrator. You will receive a notification once a decision is made.
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary btn-lg">📤 Submit Application</button>
              <a href="dashboard.php" class="btn btn-outline btn-lg">Cancel</a>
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
