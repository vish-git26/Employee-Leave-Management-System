<?php
/**
 * Employee Sidebar Include
 */
$current_page = basename($_SERVER['PHP_SELF']);

// Unread notifications count
$unread = 0;
if (isset($_SESSION['employee_id'])) {
    $nq = $conn->prepare("SELECT COUNT(*) as c FROM notifications WHERE employee_id = ? AND is_read = 0");
    $nq->bind_param("i", $_SESSION['employee_id']);
    $nq->execute();
    $unread = $nq->get_result()->fetch_assoc()['c'];
    $nq->close();
}
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">📋</div>
    <div>
      <div class="logo-text">ACROPOLIS</div>
      <div class="logo-sub">Employee Portal</div>
    </div>
  </div>
  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($_SESSION['employee_name']??'E',0,1)) ?></div>
    <div class="user-info">
      <div class="user-name"><?= htmlspecialchars($_SESSION['employee_name']??'Employee') ?></div>
      <div class="user-role"><?= htmlspecialchars($_SESSION['employee_code']??'') ?></div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <div class="nav-item">
      <a href="dashboard.php" class="nav-link <?= $current_page==='dashboard.php'?'active':'' ?>">
        <span class="nav-icon">🏠</span> Dashboard
      </a>
    </div>
    <div class="nav-section-label">Leave</div>
    <div class="nav-item">
      <a href="apply_leave.php" class="nav-link <?= $current_page==='apply_leave.php'?'active':'' ?>">
        <span class="nav-icon">📝</span> Apply for Leave
      </a>
    </div>
    <div class="nav-item">
      <a href="my_leaves.php" class="nav-link <?= $current_page==='my_leaves.php'?'active':'' ?>">
        <span class="nav-icon">📋</span> My Applications
      </a>
    </div>
    <div class="nav-item">
      <a href="leave_status.php" class="nav-link <?= $current_page==='leave_status.php'?'active':'' ?>">
        <span class="nav-icon">📊</span> Leave Status
      </a>
    </div>
    <div class="nav-section-label">Account</div>
    <div class="nav-item">
      <a href="notifications.php" class="nav-link <?= $current_page==='notifications.php'?'active':'' ?>">
        <span class="nav-icon">🔔</span> Notifications
        <?php if ($unread > 0): ?>
          <span class="badge-count"><?= $unread ?></span>
        <?php endif; ?>
      </a>
    </div>
    <div class="nav-item">
      <a href="profile.php" class="nav-link <?= $current_page==='profile.php'?'active':'' ?>">
        <span class="nav-icon">👤</span> My Profile
      </a>
    </div>
  </nav>
  <div class="sidebar-footer">
    <a href="logout.php" class="nav-link" style="color:rgba(255,100,100,.8);">
      <span class="nav-icon">🚪</span> Logout
    </a>
  </div>
</aside>
