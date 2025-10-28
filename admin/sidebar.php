<header>
  <h1>SafeHer - Admin</h1>
  <div class="admin-info">
    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</span>
    <a href="admin_logout.php" class="logout-btn">Logout</a>
  </div>
</header>

<div class="dashboard-container">
  <aside class="sidebar">
    <h2>Menu</h2>
    <ul>
      <li><a href="admin_dashboard.php" class="<?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">🏠 Dashboard</a></li>
      <li><a href="manage_users.php" class="<?php echo ($current_page == 'users') ? 'active' : ''; ?>">👥 Manage Users</a></li>
      <li><a href="admin_alerts.php">🚨 Send Alerts</a></li>
      <li><a href="reports.php" class="<?php echo ($current_page == 'reports') ? 'active' : ''; ?>">📊 Reports</a></li>
      <li><a href="settings.php" class="<?php echo ($current_page == 'settings') ? 'active' : ''; ?>">⚙️ Settings</a></li>
    </ul>
  </aside>
