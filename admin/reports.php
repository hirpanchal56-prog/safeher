<?php
include 'db_connect.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Reports | Admin Dashboard</title>
    <link rel="stylesheet" href="admin_style.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #ffe6f0;
        }

        .topbar {
            background-color: #cc0066;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
        }

        .sidebar {
            width: 220px;
            background-color: #ffb3c6;
            position: fixed;
            top: 0;
            bottom: 0;
            padding-top: 80px;
            color: #660033;
        }

        .sidebar a {
            display: block;
            color: #660033;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            border-radius: 8px;
            margin: 5px 10px;
        }

        .sidebar a.active, .sidebar a:hover {
            background-color: #cc0066;
            color: white;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
            background-color: #fff0f5;
            min-height: 100vh;
        }

        h2 {
            color: #cc0066;
            font-size: 24px;
            margin-bottom: 5px;
        }

        p.subtitle {
            color: #444;
            font-size: 15px;
        }

        .report-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .report-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .report-card h3 {
            color: #cc0066;
            margin-bottom: 15px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #ffccd5;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #ffccdd;
            color: #660033;
        }

        tr:nth-child(even) {
            background-color: #fff5f8;
        }

        .logout-btn {
            background-color: white;
            color: #cc0066;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-btn:hover {
            background-color: #ffe6f0;
        }
    </style>
</head>
<body>

<div class="topbar">
    <span>Admin Dashboard</span>
    <div>
        Welcome, Hir!
        <button class="logout-btn" onclick="window.location.href='../logout.php'">Logout</button>
    </div>
</div>

<div class="sidebar">
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="manage_users.php">👥 Manage Users</a>
    <a href="reports.php">📊 Reports</a>
    <a href="activity_reports.php" class="active">📁 Activity Reports</a>
    <a href="settings.php">⚙️ Settings</a>
</div>

<div class="content">
    <h2>Activity Reports</h2>
    <p class="subtitle">Detailed user and alert activity reports.</p>

    <div class="report-section">
        <!-- Recently Registered Users -->
        <div class="report-card">
            <h3>🧍 Recently Registered Users</h3>
            <table>
                <tr>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                </tr>
                <?php
                $res = mysqli_query($conn, "SELECT name, email, created_at FROM users ORDER BY created_at DESC LIMIT 8");
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['created_at']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No users found.</td></tr>";
                }
                ?>
            </table>
        </div>

        <!-- Recent Alerts -->
        <div class="report-card">
            <h3>🚨 Recent Alerts</h3>
            <table>
                <tr>
                    <th>User</th>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Time</th>
                </tr>
                <?php
                $res = mysqli_query($conn, "
                    SELECT u.name, a.alert_type, a.alert_message, a.alert_time
                    FROM alerts a
                    JOIN users u ON a.user_id = u.user_id
                    ORDER BY a.alert_time DESC
                    LIMIT 8
                ");
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td>{$row['name']}</td>
                                <td>{$row['alert_type']}</td>
                                <td>{$row['alert_message']}</td>
                                <td>{$row['alert_time']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No alerts found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
