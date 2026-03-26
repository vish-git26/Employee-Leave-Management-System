/**
 * Employee Leave Management System — Main JavaScript
 * Handles: Form validation, date logic, UI interactions
 */

document.addEventListener('DOMContentLoaded', function () {

  // ── Auto-dismiss alerts after 4 seconds ──
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-8px)';
      alert.style.transition = 'all 0.4s ease';
      setTimeout(() => alert.remove(), 400);
    }, 4000);
  });

  // ── Sidebar toggle (mobile) ──
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('.sidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (e) => {
      if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    });
  }

  // ── Modal open/close ──
  document.querySelectorAll('[data-modal-open]').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.dataset.modalOpen);
      if (target) target.classList.add('active');
    });
  });
  document.querySelectorAll('.modal-close, [data-modal-close]').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.closest('.modal-overlay')?.classList.remove('active');
    });
  });
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('active');
    });
  });

  // ── Leave Application Form Validation ──
  const leaveForm = document.getElementById('leaveForm');
  if (leaveForm) {
    const fromDateInput = document.getElementById('from_date');
    const toDateInput   = document.getElementById('to_date');
    const totalDaysSpan = document.getElementById('totalDays');

    // Set minimum date to today (prevent past dates)
    const today = new Date();
    const todayStr = today.toISOString().split('T')[0];
    if (fromDateInput) fromDateInput.setAttribute('min', todayStr);
    if (toDateInput)   toDateInput.setAttribute('min', todayStr);

    // Auto-calculate total days
    function calcDays() {
      if (!fromDateInput.value || !toDateInput.value) return;
      const from = new Date(fromDateInput.value);
      const to   = new Date(toDateInput.value);
      if (to >= from) {
        const diff = Math.round((to - from) / (1000 * 60 * 60 * 24)) + 1;
        if (totalDaysSpan) {
          totalDaysSpan.textContent = diff + (diff === 1 ? ' Day' : ' Days');
        }
      }
    }
    if (fromDateInput) fromDateInput.addEventListener('change', calcDays);
    if (toDateInput)   toDateInput.addEventListener('change', calcDays);

    // Form submit validation
    leaveForm.addEventListener('submit', function (e) {
      let valid = true;
      clearErrors();

      const leaveType = document.getElementById('leave_type');
      const reason    = document.getElementById('reason');

      // Leave type
      if (!leaveType || !leaveType.value) {
        showError(leaveType, 'Please select a leave type.');
        valid = false;
      }

      // From date — required
      if (!fromDateInput || !fromDateInput.value) {
        showError(fromDateInput, 'From date is required.');
        valid = false;
      }

      // To date — required
      if (!toDateInput || !toDateInput.value) {
        showError(toDateInput, 'To date is required.');
        valid = false;
      }

      // Date logic checks
      if (fromDateInput && toDateInput && fromDateInput.value && toDateInput.value) {
        const from = new Date(fromDateInput.value);
        const to   = new Date(toDateInput.value);
        const now  = new Date(todayStr);

        // No past dates
        if (from < now) {
          showError(fromDateInput, 'From date cannot be in the past.');
          valid = false;
        }
        // From <= To
        if (to < from) {
          showError(toDateInput, '"To Date" cannot be earlier than "From Date".');
          valid = false;
        }
      }

      // Reason — required
      if (!reason || reason.value.trim().length < 5) {
        showError(reason, 'Please provide a reason (at least 5 characters).');
        valid = false;
      }

      if (!valid) e.preventDefault();
    });
  }

  // ── Admin Login Validation ──
  const adminLoginForm = document.getElementById('adminLoginForm');
  if (adminLoginForm) {
    adminLoginForm.addEventListener('submit', function (e) {
      let valid = true;
      clearErrors();
      const username = document.getElementById('username');
      const password = document.getElementById('password');
      if (!username.value.trim()) { showError(username, 'Username is required.'); valid = false; }
      if (!password.value.trim()) { showError(password, 'Password is required.'); valid = false; }
      if (password.value.length < 6) { showError(password, 'Password must be at least 6 characters.'); valid = false; }
      if (!valid) e.preventDefault();
    });
  }

  // ── Employee Login Validation ──
  const empLoginForm = document.getElementById('empLoginForm');
  if (empLoginForm) {
    empLoginForm.addEventListener('submit', function (e) {
      let valid = true;
      clearErrors();
      const email    = document.getElementById('email');
      const password = document.getElementById('password');
      if (!email.value.trim()) { showError(email, 'Email is required.'); valid = false; }
      else if (!isValidEmail(email.value)) { showError(email, 'Enter a valid email address.'); valid = false; }
      if (!password.value.trim()) { showError(password, 'Password is required.'); valid = false; }
      if (password.value.length < 6) { showError(password, 'Password must be at least 6 characters.'); valid = false; }
      if (!valid) e.preventDefault();
    });
  }

  // ── Add/Edit Employee Validation ──
  const empForm = document.getElementById('employeeForm');
  if (empForm) {
    empForm.addEventListener('submit', function (e) {
      let valid = true;
      clearErrors();
      const fields = [
        { id: 'full_name',   msg: 'Full name is required.' },
        { id: 'email',       msg: 'Email is required.', email: true },
        { id: 'department',  msg: 'Department is required.' },
        { id: 'position',    msg: 'Position is required.' },
        { id: 'join_date',   msg: 'Join date is required.' },
      ];
      fields.forEach(f => {
        const el = document.getElementById(f.id);
        if (!el) return;
        if (!el.value.trim()) { showError(el, f.msg); valid = false; }
        else if (f.email && !isValidEmail(el.value)) { showError(el, 'Enter a valid email.'); valid = false; }
      });
      // Password validation — only for add (not edit)
      const passwordEl = document.getElementById('password');
      const isEdit = empForm.dataset.mode === 'edit';
      if (!isEdit && passwordEl) {
        if (!passwordEl.value.trim()) { showError(passwordEl, 'Password is required.'); valid = false; }
        else if (passwordEl.value.length < 6) { showError(passwordEl, 'Password must be at least 6 characters.'); valid = false; }
      }
      if (!valid) e.preventDefault();
    });
  }

  // ── Search / Filter table (client-side) ──
  const searchInput = document.getElementById('tableSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      const rows = document.querySelectorAll('.searchable-row');
      let visible = 0;
      rows.forEach(row => {
        const match = row.textContent.toLowerCase().includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
      });
      const noResult = document.getElementById('noSearchResult');
      if (noResult) noResult.style.display = visible === 0 ? '' : 'none';
    });
  }

  // ── Status Filter ──
  const statusFilter = document.getElementById('statusFilter');
  if (statusFilter) {
    statusFilter.addEventListener('change', function () {
      const val = this.value;
      const rows = document.querySelectorAll('.searchable-row');
      rows.forEach(row => {
        if (!val || row.dataset.status === val) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  }

  // ── Delete confirmation ──
  document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
    btn.addEventListener('click', function (e) {
      if (!confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
        e.preventDefault();
      }
    });
  });

  // ── Password toggle ──
  document.querySelectorAll('.pwd-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
      const inp = this.previousElementSibling;
      if (inp.type === 'password') {
        inp.type = 'text';
        this.textContent = '🙈';
      } else {
        inp.type = 'password';
        this.textContent = '👁️';
      }
    });
  });

  // ── Helper functions ──
  function showError(el, msg) {
    if (!el) return;
    el.classList.add('is-invalid');
    const div = document.createElement('div');
    div.className = 'invalid-feedback';
    div.textContent = msg;
    el.parentNode.appendChild(div);
  }
  function clearErrors() {
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
  }
  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

});
