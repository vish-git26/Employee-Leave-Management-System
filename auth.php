<?php
/**
 * Session & Authentication Helper
 * Employee Leave Management System
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if admin is logged in
 * Redirect to login if not authenticated
 */
function requireAdminLogin() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: " . BASE_URL . "admin/login.php");
        exit();
    }
}

/**
 * Check if employee is logged in
 * Redirect to login if not authenticated
 */
function requireEmployeeLogin() {
    if (!isset($_SESSION['employee_id'])) {
        header("Location: " . BASE_URL . "employee/login.php");
        exit();
    }
}

/**
 * Sanitize input data
 */
function sanitize($conn, $data) {
    return htmlspecialchars(strip_tags($conn->real_escape_string(trim($data))));
}

/**
 * Calculate number of working days between two dates
 */
function calculateDays($from, $to) {
    $from_dt = new DateTime($from);
    $to_dt = new DateTime($to);
    $diff = $from_dt->diff($to_dt);
    return $diff->days + 1;
}

/**
 * Format date for display
 */
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

/**
 * Get status badge HTML
 */
function getStatusBadge($status) {
    $badges = [
        'pending'  => '<span class="badge badge-pending">⏳ Pending</span>',
        'approved' => '<span class="badge badge-approved">✅ Approved</span>',
        'rejected' => '<span class="badge badge-rejected">❌ Rejected</span>',
    ];
    return $badges[$status] ?? '<span class="badge">Unknown</span>';
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Base URL — update if your folder name differs
define('BASE_URL', '/leave-management/');
?>
