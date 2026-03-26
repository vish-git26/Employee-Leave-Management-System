<?php
/**
 * Admin — Employee Management
 * Employee Leave Management System
 */
require_once '../includes/auth.php';
require_once '../config/db.php';
requireAdminLogin();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        setFlash('success', '✅ Employee deleted successfully.');
    } else {
        setFlash('danger', '❌ Could not delete employee.');
    }
    $stmt->close();
    header("Location: employees.php"); exit();
}

$flash = getFlash();

// Fetch all employees
$employees = $conn->query("SELECT * FROM employees ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employees — Admin | LeaveDesk</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-content">
    <div class="topbar">
      <div class="d-flex align-center gap-2">
        <button id="sidebarToggle" style="background:none;border:none;font-size:1.3rem;cursor:pointer;display:none">☰</button>
        <span class="topbar-title">Employee Management</span>
      </div>
      <div class="topbar-right">
        <a href="add_employee.php" class="btn btn-gold btn-sm">+ Add Employee</a>
      </div>
    </div>
    <div class="page-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h2>👥 Employees</h2>
        <p>Manage your workforce — add, edit, or remove employees.</p>
      </div>

      <div class="card">
        <div class="card-header">
          <h3>All Employees</h3>
          <span class="text-muted" style="font-size:.85rem;"><?= $employees->num_rows ?> records</span>
        </div>
        <div class="card-body" style="padding-bottom:0">
          <div class="filter-bar">
            <div class="search-box">
              <span class="si">🔍</span>
              <input type="text" id="tableSearch" placeholder="Search by name, ID, department...">
            </div>
            <select class="filter-select" id="statusFilter">
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Department</th>
                <th>Position</th>
                <th>Phone</th>
                <th>Join Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $i=1; while ($e = $employees->fetch_assoc()): ?>
              <tr class="searchable-row" data-status="<?= $e['status'] ?>">
                <td><?= $i++ ?></td>
                <td>
                  <div class="emp-name-cell">
                    <div class="emp-mini-avatar"><?= strtoupper(substr($e['full_name'],0,1)) ?></div>
                    <div class="emp-mini-info">
                      <div class="emp-mini-name"><?= htmlspecialchars($e['full_name']) ?></div>
                      <div class="emp-mini-id"><?= htmlspecialchars($e['employee_id']) ?> · <?= htmlspecialchars($e['email']) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= htmlspecialchars($e['department']) ?></td>
                <td><?= htmlspecialchars($e['position']) ?></td>
                <td><?= htmlspecialchars($e['phone'] ?: '—') ?></td>
                <td><?= formatDate($e['join_date']) ?></td>
                <td>
                  <span class="badge badge-<?= $e['status'] ?>">
                    <?= $e['status'] === 'active' ? '✅ Active' : '⛔ Inactive' ?>
                  </span>
                </td>
                <td>
                  <div class="d-flex gap-1">
                    <a href="edit_employee.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                    <a href="employees.php?delete=<?= $e['id'] ?>" class="btn btn-sm btn-danger btn-delete-confirm">🗑️</a>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
              <?php if ($employees->num_rows === 0): ?>
                <tr><td colspan="8" class="text-center text-muted" style="padding:2rem">No employees found. <a href="add_employee.php">Add one →</a></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
          <tr id="noSearchResult" style="display:none"><td colspan="8" class="text-center text-muted" style="padding:1.5rem">No matching records found.</td></tr>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
