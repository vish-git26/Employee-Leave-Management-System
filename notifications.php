<?php
/**
 * Employee — Notifications
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireEmployeeLogin();

$emp_id = $_SESSION['employee_id'];

// Mark all as read
$conn->query("UPDATE notifications SET is_read = 1 WHERE employee_id = $emp_id");

// Fetch all notifications
$notifs = $conn->query("SELECT * FROM notifications WHERE employee_id = $emp_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications — ACROPOLIS</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">☰</button>
        <span class="topbar-title">Notifications</span>
      </div>
    </div>
    <div class="page-content">
      <div class="page-header">
        <h2>🔔 Notifications</h2>
        <p>Stay updated on your leave request decisions.</p>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>All Notifications</h3>
          <span class="text-muted" style="font-size:.85rem;"><?= $notifs->num_rows ?> total</span>
        </div>
        <div class="card-body" style="padding:0">
          <?php if ($notifs->num_rows === 0): ?>
            <div class="empty-state">
              <div class="empty-icon">🔕</div>
              <h4>No Notifications</h4>
              <p>You're all caught up! Notifications will appear here when your leave is reviewed.</p>
            </div>
          <?php else: ?>
            <?php while ($n = $notifs->fetch_assoc()):
              // Guess icon/type from message content
              $icon = '📋';
              $type_class = '';
              if (stripos($n['message'], 'approved') !== false) { $icon = '✅'; $type_class = 'approved'; }
              elseif (stripos($n['message'], 'rejected') !== false) { $icon = '❌'; $type_class = 'rejected'; }
              elseif (stripos($n['message'], 'submitted') !== false) { $icon = '📤'; $type_class = 'pending'; }
            ?>
            <div style="display:flex;align-items:flex-start;gap:1rem;padding:1.125rem 1.5rem;border-bottom:1px solid var(--gray-100);">
              <div style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;
                background:<?= $type_class==='approved' ? 'var(--success-bg)' : ($type_class==='rejected' ? 'var(--danger-bg)' : 'var(--info-bg)') ?>">
                <?= $icon ?>
              </div>
              <div style="flex:1;">
                <div style="font-size:.9rem;color:var(--gray-800);line-height:1.5;"><?= htmlspecialchars($n['message']) ?></div>
                <div style="font-size:.78rem;color:var(--gray-400);margin-top:.3rem;">
                  🕐 <?= date('d M Y, h:i A', strtotime($n['created_at'])) ?>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
