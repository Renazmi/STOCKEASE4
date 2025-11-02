<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - StockEase</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --text-color: #fff;
            --hover-color: rgba(255, 255, 255, 0.2);
            --active-color: rgba(255, 255, 255, 0.3);
            --shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            color: var(--text-color);
            overflow-x: hidden;
            position: relative;
        }

        /* Video Background */
        .video-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
        }

        .video-container video {
            min-width: 100%;
            min-height: 100%;
            object-fit: cover;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
            pointer-events: none;
        }

        /* Glass Effect */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow);
            position: relative;
            z-index: 1;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            padding: 20px 0;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .sidebar-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shimmer 2s infinite;
        }

        .sidebar-header h1 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .sidebar-header h1 i {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1.5rem;
        }

        .sidebar-header h1 span {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 1;
        }

        .sidebar.collapsed .sidebar-header h1 span {
            opacity: 0;
            width: 0;
            transform: translateX(20px);
        }

        .sidebar.collapsed .sidebar-header h1 i {
            transform: rotate(360deg);
            font-size: 1.8rem;
        }

        .admin-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .admin-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.05);
        }

        .admin-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transition: all 0.5s ease;
        }

        .admin-nav .nav-link:hover::before {
            left: 100%;
        }

        .admin-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00f2fe, #4facfe);
            transition: width 0.3s ease;
        }

        .admin-nav .nav-link:hover::after {
            width: 100%;
        }

        .admin-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .admin-nav .nav-link.active::after {
            width: 100%;
        }

        .admin-nav .nav-link:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.1);
        }

        .admin-nav .nav-link i {
            width: 30px;
            font-size: 1.2rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .admin-nav .nav-link:hover i {
            transform: translateY(-2px);
            color: #4facfe;
        }

        .admin-nav .nav-link span {
            margin-left: 10px;
            opacity: 1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .sidebar.collapsed .nav-link {
            padding: 12px;
            justify-content: center;
        }

        .sidebar.collapsed .nav-link span {
            opacity: 0;
            width: 0;
            transform: translateX(10px);
        }

        .sidebar.collapsed .nav-link i {
            margin: 0;
            font-size: 1.4rem;
            transform: rotate(360deg);
        }

        .sidebar.collapsed .nav-item:hover .nav-link i {
            transform: scale(1.2) rotate(360deg);
        }

        /* Toggle Button Styles */
        .toggle-sidebar {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            cursor: pointer;
            font-size: 1.2rem;
            padding: 8px;
            border-radius: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .toggle-sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transition: all 0.5s ease;
        }

        .toggle-sidebar:hover::before {
            left: 100%;
        }

        .toggle-sidebar:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.05);
        }

        .toggle-sidebar i {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.collapsed + .main-content .toggle-sidebar i {
            transform: rotate(-180deg);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: calc(100% - 280px);
        }

        .main-content.expanded {
            margin-left: 80px;
            width: calc(100% - 80px);
        }

        /* Header */
        .dashboard-header {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            animation: fadeInDown 0.5s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .left-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Stats Grid */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            padding: 20px;
            border-radius: 15px;
            transition: var(--transition);
            animation: fadeIn 0.5s ease;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .stat-card:hover {
            transform: translateY(-5px) rotateX(10deg);
        }

        .stat-card h3 {
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 600;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        /* Recent Activity */
        .recent-activity {
            padding: 20px;
            border-radius: 15px;
            animation: fadeInUp 0.5s ease;
        }

        .table-container {
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.1);
        }

        tbody tr {
            background: var(--glass-bg);
            transition: var(--transition);
        }

        tbody tr:hover {
            transform: scale(1.01);
            background: var(--hover-color);
        }

        tbody tr td:first-child {
            border-radius: 10px 0 0 10px;
        }

        tbody tr td:last-child {
            border-radius: 0 10px 10px 0;
        }

        /* Buttons */
        .btn {
            padding: 8px 16px;
            border-radius: 10px;
            border: 1px solid var(--glass-border);
            background: var(--glass-bg);
            color: var(--text-color);
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
        }

        .btn:hover {
            background: var(--hover-color);
            transform: translateY(-2px);
        }

        .btn-logout {
            background: rgba(220, 53, 69, 0.3);
            padding: 8px 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-logout i {
            font-size: 1.1rem;
        }

        .btn-logout:hover {
            background: rgba(220, 53, 69, 0.5);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* Loading Animation */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 1.5s infinite;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .nav-link span {
                opacity: 0;
                width: 0;
            }
            .main-content {
                margin-left: 70px;
                width: calc(100% - 70px);
            }
            .stats-container {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        /* User Management Styles */
        .table-container table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-container th {
            color: #fff;
            font-weight: 500;
            padding: 12px;
            text-align: left;
            background: rgba(255, 255, 255, 0.1);
        }

        .table-container td {
            padding: 12px;
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        .table-container tr td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        .table-container tr td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .table-container tbody tr {
            transition: transform 0.3s ease;
        }

        .table-container tbody tr:hover {
            transform: translateX(5px);
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 500;
            text-transform: capitalize;
        }

        .badge-active {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .badge-banned {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .badge-restricted {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .search-box {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #000;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .search-box:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .search-box::placeholder {
            color: rgba(0, 0, 0, 0.6);
        }
        
        select.search-box option {
            color: #000;
            background: #fff;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin: 0 2px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            position: relative;
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            border-radius: 15px;
            padding: 20px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .close {
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close:hover {
            color: #dc3545;
            transform: scale(1.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #fff;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.9);
            color: #000;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4facfe;
            background: #fff;
        }

        .form-group select option {
            background: #fff;
            color: #000;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #00f2fe, #4facfe);
            color: #fff;
            border: none;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Content Views */
        .content-view {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 100px);
            padding: 20px;
        }

        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 4px;
            color: white;
            z-index: 1001;
            animation: slideIn 0.5s ease-out;
        }
        
        .notification.success {
            background-color: #4CAF50;
        }
        
        .notification.error {
            background-color: #f44336;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <div class="video-container">
        <video autoplay muted loop id="myVideo">
            <source src="/images1/loginbg.mp4" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar glass" id="sidebar">
        <div class="sidebar-header">
            <h1>
                <i class="fas fa-box-open"></i>
                <span>StockEase</span>
            </h1>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="/admin/dashboard" class="nav-link active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="/admin/dashboard?view=manage_users" class="nav-link">
                    <i class="fas fa-users-cog"></i>
                    <span>Manage Users</span>
                </a></li>
                <li><a href="/admin/inventory" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>Inventory</span>
                </a></li>
                <li><a href="/admin/reports" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a></li>
                <li><a href="/admin/settings" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a></li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header glass">
            <div class="left-section">
                <button class="toggle-sidebar" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div style="display: flex; align-items: center; gap: 10px; margin-left: 15px;">
                    <?php if (!empty($currentUser['profile_image'])): ?>
                        <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: rgba(255, 255, 255, 0.1);">
                            <img src="<?= base_url('images1/profile/' . $currentUser['profile_image'] . '?v=' . time()) ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <i class="fas fa-user" style="display:none; color: rgba(255, 255, 255, 0.7);"></i>
                        </div>
                    <?php else: ?>
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user" style="color: rgba(255, 255, 255, 0.7);"></i>
                        </div>
                    <?php endif; ?>
                    <span>Welcome, <?= esc($currentUser['username']) ?></span>
                </div>
            </div>
            <button class="btn btn-logout" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>

        <!-- Dashboard View -->
        <div class="content-view" id="dashboardView">
            <div class="stats-container">
                <div class="stat-card glass">
                    <h3><i class="fas fa-users"></i> Total Users</h3>
                    <div class="stat-value" id="totalUsers"><?= esc($totalUsers) ?></div>
                </div>
                <div class="stat-card glass">
                    <h3><i class="fas fa-box"></i> Total Products</h3>
                    <div class="stat-value" id="totalProducts"><?= esc($totalProducts) ?></div>
                </div>
                <div class="stat-card glass">
                    <h3><i class="fas fa-exclamation-triangle"></i> Low Stock</h3>
                    <div class="stat-value" id="lowStock"><?= esc($lowStockText) ?></div>
                </div>
                <div class="stat-card glass">
                    <h3 style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                        <span><i class="fas fa-chart-line"></i> Today's Activity</span>
                        <button class="btn" id="resetTodayBtn" title="Reset today's activity">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </h3>
                    <div class="stat-value" id="todayActivity"><?= esc($todayActivityText) ?></div>
                </div>
            </div>

            <div class="recent-activity glass">
                <h2 style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                    <span><i class="fas fa-history"></i> Recent Activity</span>
                    <button class="btn" id="resetRecentBtn" title="Clear all recent activity">
                        <i class="fas fa-trash"></i> Reset
                    </button>
                </h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody id="activityLog">
                            <?php if (!empty($activities)) { foreach ($activities as $a) { ?>
                                <tr>
                                    <td><?= esc($a['time'] ?? $a['created_at'] ?? '') ?></td>
                                    <td><?= esc($a['user'] ?? '') ?></td>
                                    <td><?= esc($a['action'] ?? '') ?></td>
                                    <td><?= esc($a['details'] ?? '') ?></td>
                                </tr>
                            <?php } } else { ?>
                                <tr><td colspan="4">No recent Activity is recorded yet</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Manage Users View -->
        <div class="content-view" id="manageUsersView" style="display: <?= ($view === 'manage_users') ? 'block' : 'none' ?>;">
            <div class="action-bar">
                <div style="display: flex; gap: 10px;">
                    <input type="text" class="search-box" id="userSearch" placeholder="Search users...">
                    <select id="statusFilter" class="search-box">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="banned">Banned</option>
                        <option value="restricted">Pending</option>
                    </select>
                    <select id="roleFilter" class="search-box">
                        <option value="">All Roles</option>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button class="btn" onclick="openAddUserModal()">
                    <i class="fas fa-user-plus"></i> Add New User
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersList">
                        <!-- Users will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add User Modal -->
        <div id="addUserModal" class="modal">
            <div class="modal-content glass">
                <span class="close">&times;</span>
                <h2>Add New User</h2>
                <form id="addUserForm" method="POST">
                    <div class="form-group">
                        <label for="newUsername">Username:</label>
                        <input type="text" id="newUsername" name="username" required minlength="3" maxlength="50">
                    </div>
                    <div class="form-group">
                        <label for="newEmail">Email:</label>
                        <input type="email" id="newEmail" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">Password:</label>
                        <input type="password" id="newPassword" name="password" required minlength="8">
                        <small>Password must be at least 8 characters long</small>
                    </div>
                    <div class="form-group">
                        <label for="newRole">Role:</label>
                        <select id="newRole" name="role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="newStatus">Status:</label>
                        <select id="newStatus" name="status" required>
                            <option value="active">Active</option>
                            <option value="banned">Banned</option>
                            <option value="restricted">Restricted</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleSidebar = document.getElementById('toggleSidebar');

        toggleSidebar.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Logout function - redirects to correct login URL
        function logout() {
            if (!confirm('Are you sure you want to log out?')) {
                return;
            }
            // Call logout endpoint then redirect to login page
            fetch('/auth/logout', {
                method: 'GET',
                credentials: 'same-origin'
            }).then(() => {
                // Force redirect to login page - always use http://localhost:8080/
                window.location.replace('http://localhost:8080/');
            }).catch(() => {
                // Even if fetch fails, redirect to login
                window.location.replace('http://localhost:8080/');
            });
        }

        // Confirm logout on any logout link (for sidebar links)
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href*="logout"]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent default navigation
                    if (!confirm('Are you sure you want to log out?')) {
                        return;
                    }
                    // Call logout then redirect
                    fetch('/auth/logout', {
                        method: 'GET',
                        credentials: 'same-origin'
                    }).then(() => {
                        window.location.replace('http://localhost:8080/');
                    }).catch(() => {
                        window.location.replace('http://localhost:8080/');
                    });
                });
            });
        });

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }

        // Refresh only stats (Today's Activity, etc.) without touching Recent Activity
        function refreshStatsOnly() {
            fetch('/admin/get-statistics', {
                method: 'POST',
                credentials: 'same-origin'
            })
                .then(r => r.ok ? r.json() : Promise.reject())
                .then(d => {
                    if (!d) return;
                    const tu = document.getElementById('totalUsers');
                    const tp = document.getElementById('totalProducts');
                    const ls = document.getElementById('lowStock');
                    const ta = document.getElementById('todayActivity');
                    if (tu && typeof d.totalUsers !== 'undefined') tu.textContent = d.totalUsers;
                    if (tp && typeof d.totalProducts !== 'undefined') tp.textContent = d.totalProducts;
                    if (ls && typeof d.lowStock !== 'undefined') ls.textContent = d.lowStock || 'N/A';
                    if (ta && typeof d.todayActivity !== 'undefined') ta.textContent = d.todayActivity;
                }).catch(() => {});
        }

        // Refresh only Recent Activity log
        function refreshActivityLogOnly() {
            const activityLog = document.getElementById('activityLog');
            if (activityLog) {
                fetch('/admin/get-activity', { credentials: 'same-origin' })
                    .then(r => r.ok ? r.json() : Promise.reject())
                    .then(data => {
                        if (!data || !data.success || !Array.isArray(data.activities)) {
                            activityLog.innerHTML = '<tr><td colspan="4">No recent Activity is recorded yet</td></tr>';
                            return;
                        }
                        if (data.activities.length === 0) {
                            activityLog.innerHTML = '<tr><td colspan="4">No recent Activity is recorded yet</td></tr>';
                            return;
                        }
                        activityLog.innerHTML = data.activities.map(a => `
                            <tr>
                                <td>${escapeHtml(a.time || a.created_at || '')}</td>
                                <td>${escapeHtml(a.user || '')}</td>
                                <td>${escapeHtml(a.action || '')}</td>
                                <td>${escapeHtml(a.details || '')}</td>
                            </tr>
                        `).join('');
                    }).catch(() => {
                        activityLog.innerHTML = '<tr><td colspan="4">No recent Activity is recorded yet</td></tr>';
                    });
            }
        }

        // Periodically refresh stats and recent activity to reflect live changes
        function refreshDashboard() {
            refreshStatsOnly();
            refreshActivityLogOnly();
        }

        // Helper function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        document.addEventListener('DOMContentLoaded', function() {
            setInterval(refreshDashboard, 30000);
        });

        // Reset handlers with password confirmation - instant reset for both
        function askPasswordAndReset(type) {
            const proceed = confirm(type === 'today' ? "Reset today's activity? This will remove today's sales and stock additions." : "Reset all recent activity logs? This will clear the audit trail.");
            if (!proceed) return;
            const pwd = prompt('Enter admin password to confirm:');
            if (!pwd) return;
            
            // Show loading state
            const activityLog = document.getElementById('activityLog');
            if (activityLog && type === 'recent') {
                activityLog.innerHTML = '<tr><td colspan="4">Resetting...</td></tr>';
            }
            
            fetch('/admin/reset-activity', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ type, password: pwd })
            }).then(r => r.ok ? r.json() : Promise.reject(new Error('Failed to reset'))).then(res => {
                if (res && res.success) {
                    // Instant refresh - update only what was reset
                    if (type === 'today') {
                        // Only refresh Today's Activity stat, not Recent Activity
                        refreshStatsOnly();
                    } else if (type === 'recent') {
                        // Only refresh Recent Activity log, not Today's Activity
                        refreshActivityLogOnly();
                    }
                    
                    // Show success notification briefly
                    const notification = document.createElement('div');
                    notification.style.cssText = 'position: fixed; top: 20px; right: 20px; padding: 15px 25px; background: linear-gradient(90deg, #00b09b, #96c93d); color: white; border-radius: 8px; z-index: 10000; animation: slideIn 0.3s ease-out;';
                    notification.textContent = type === 'today' ? "Today's activity reset successfully" : 'Recent activity cleared successfully';
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.style.animation = 'slideOut 0.3s ease-out';
                        setTimeout(() => notification.remove(), 300);
                    }, 2000);
                } else {
                    alert(res && res.message ? res.message : 'Reset failed');
                    // Refresh anyway to check actual state - only refresh what was attempted
                    if (type === 'today') {
                        refreshStatsOnly();
                    } else if (type === 'recent') {
                        refreshActivityLogOnly();
                    }
                }
            }).catch(error => {
                console.error('Reset error:', error);
                alert('Reset failed: ' + (error.message || 'Network error'));
                // Refresh anyway to check actual state - only refresh what was attempted
                if (type === 'today') {
                    refreshStatsOnly();
                } else if (type === 'recent') {
                    refreshActivityLogOnly();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const rt = document.getElementById('resetTodayBtn');
            const rr = document.getElementById('resetRecentBtn');
            rt && rt.addEventListener('click', () => askPasswordAndReset('today'));
            rr && rr.addEventListener('click', () => askPasswordAndReset('recent'));
        });

        // Navigation handling - only intercept manage users link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Only handle manage users link with view parameter - let other links navigate normally
                if (href && href.includes('view=manage_users')) {
                    e.preventDefault();
                    // Update URL without page reload
                    window.history.pushState({ view: 'manageUsers' }, '', href);
                    showView('manageUsers');
                    // Update active state
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    // Load users data
                    loadUsers();
                }
                // For all other links, allow normal navigation (don't preventDefault)
            });
        });

        // Show/hide views
        function showView(viewId) {
            // Hide all views
            document.querySelectorAll('.content-view').forEach(view => {
                view.style.display = 'none';
            });
            
            // Show the selected view
            const selectedView = document.getElementById(viewId + 'View');
            if (selectedView) {
                selectedView.style.display = 'block';
                
                // Load data for manage users view
                if (viewId === 'manageUsers') {
                    loadUsers();
                }
            }
        }

        // Check URL parameters on page load
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const view = urlParams.get('view');
            
            if (view === 'manage_users') {
                showView('manageUsers');
                document.querySelectorAll('.nav-link').forEach(l => {
                    if (l.getAttribute('href').includes('view=manage_users')) {
                        l.classList.add('active');
                    } else {
                        l.classList.remove('active');
                    }
                });
                // Load users immediately when view is shown
                loadUsers();
            }
        });

        // User Management Functions
        function loadUsers(searchTerm = '', statusFilter = '', roleFilter = '') {
            const usersList = document.getElementById('usersList');
            usersList.innerHTML = '<tr><td colspan="8" style="text-align: center;"><i class="fas fa-spinner fa-spin"></i> Loading users...</td></tr>';
            
            const params = new URLSearchParams();
            if (searchTerm) params.append('search', searchTerm);
            if (statusFilter) params.append('status', statusFilter);
            if (roleFilter) params.append('role', roleFilter);

            fetch('/admin/get-users?' + params.toString(), {
                credentials: 'same-origin'
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        if (data.users.length === 0) {
                            usersList.innerHTML = '<tr><td colspan="8" style="text-align: center;">No users found</td></tr>';
                        } else {
                            usersList.innerHTML = data.users.map(user => `
                                <tr>
                                    <td>${user.id}</td>
                                    <td>${user.username}</td>
                                    <td>${user.email}</td>
                                    <td>${user.role}</td>
                                    <td>
                                        <span class="badge badge-${user.status.toLowerCase()}">
                                            ${user.status.toLowerCase() === 'restricted' ? 'Pending' : user.status}
                                        </span>
                                    </td>
                                    <td class="last-login-cell" data-last-login="${user.last_login || ''}">
                                        ${formatTimeAgo(user.last_login)}
                                    </td>
                                    <td>${user.created_at}</td>
                                    <td>
                                        <button class="btn" onclick="viewUser(${JSON.stringify(user)})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        ${user.status === 'restricted' ? `
                                        <button class="btn" onclick="approveUser(${user.id})" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>` : ''}
                                        <button class="btn btn-danger" title="Delete"
                                                onclick="deleteUser(${user.id})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <button class="btn" onclick="changeUserRole(${user.id}, '${user.role}')" title="Change Role">
                                            <i class="fas fa-user-tag"></i>
                                        </button>
                                    </td>
                                </tr>
                            `).join('');
                        }
                    } else {
                        usersList.innerHTML = '<tr><td colspan="8" style="text-align: center; color: red;">Error loading users: ' + (data.message || 'Unknown error') + '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error loading users:', error);
                    usersList.innerHTML = '<tr><td colspan="8" style="text-align: center; color: red;">Error loading users: ' + error.message + '</td></tr>';
                });
        }

        // Helper to format "time ago" strings
        function formatTimeAgo(dateString) {
            if (!dateString) return 'Never';
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return 'Never';
            const seconds = Math.floor((Date.now() - date.getTime()) / 1000);
            
            // Handle negative seconds (future dates)
            if (seconds < 0) return 'Just now';
            
            // Less than 60 seconds = Just now
            if (seconds < 60) return 'Just now';
            
            // Between 60-119 seconds (1-2 minutes) = show "Online" for very recent activity
            // This gives a visual indicator that the user was active within the last 2 minutes
            if (seconds >= 60 && seconds < 120) return 'Online';
            
            // Define intervals with proper labels (in descending order)
            const intervals = [
                { label: 'y', secs: 31536000 },      // year
                { label: 'mo', secs: 2592000 },     // month
                { label: 'week', secs: 604800 },    // week (changed from 'w' to 'week')
                { label: 'd', secs: 86400 },         // day
                { label: 'h', secs: 3600 },          // hour
                { label: 'm', secs: 60 }            // minute
            ];
            
            // Find the largest interval that fits
            for (const i of intervals) {
                const val = Math.floor(seconds / i.secs);
                if (val >= 1) {
                    return `${val}${i.label}`;  // Format: 1m, 2m, 1h, 1d, 1week, etc.
                }
            }
            return 'Just now';
        }

        // Update timestamps dynamically without reloading
        function updateLastLoginTimestamps() {
            const lastLoginCells = document.querySelectorAll('.last-login-cell');
            lastLoginCells.forEach(cell => {
                const lastLogin = cell.getAttribute('data-last-login');
                if (lastLogin) {
                    cell.textContent = formatTimeAgo(lastLogin);
                }
            });
        }

        // Heartbeat to keep current user Online
        function sendHeartbeat() {
            fetch('/auth/heartbeat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=heartbeat'
            }).catch(() => {});
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            sendHeartbeat();
            setInterval(sendHeartbeat, 60000); // Send heartbeat every 60 seconds
            
            // Refresh user list every 60 seconds
            setInterval(() => {
                const manageView = document.getElementById('manageUsersView');
                if (manageView && manageView.style.display !== 'none') {
                    const searchTerm = document.getElementById('userSearch').value;
                    const statusFilter = document.getElementById('statusFilter').value;
                    const roleFilter = document.getElementById('roleFilter').value;
                    loadUsers(searchTerm, statusFilter, roleFilter);
                }
            }, 60000);
            
            // Update timestamps every 30 seconds without full reload
            setInterval(() => {
                const manageView = document.getElementById('manageUsersView');
                if (manageView && manageView.style.display !== 'none') {
                    updateLastLoginTimestamps();
                }
            }, 30000); // Update every 30 seconds
        });

        // Modal functions
        function openAddUserModal() {
            document.getElementById('addUserModal').style.display = 'block';
        }

        document.querySelector('#addUserModal .close').addEventListener('click', function() {
            document.getElementById('addUserModal').style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('addUserModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        function viewUser(user) {
            alert('Edit user functionality - User ID: ' + user.id);
            // TODO: Implement edit user modal
        }

        // Delete user with confirmation
        function deleteUser(userId) {
            if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                return;
            }
            const form = new FormData();
            form.append('action', 'deleteUser');
            form.append('id', String(userId));
            
            fetch('/admin/manage-user', {
                method: 'POST',
                credentials: 'same-origin',
                body: form
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    loadUsers();
                    showNotification('User deleted successfully', 'success');
                } else {
                    showNotification(data.message || 'An error occurred', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            });
        }

        // Approve restricted user
        function approveUser(userId) {
            if (!confirm('Are you sure you want to approve this user?')) {
                return;
            }
            const form = new FormData();
            form.append('action', 'updateStatus');
            form.append('id', String(userId));
            form.append('status', 'active');
            form.append('reason', 'Approved by admin');
            
            fetch('/admin/manage-user', {
                method: 'POST',
                credentials: 'same-origin',
                body: form
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    loadUsers();
                    showNotification('User approved successfully', 'success');
                } else {
                    showNotification(data.message || 'An error occurred', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            });
        }

        // Change user role
        function changeUserRole(userId, currentRole) {
            const newRole = prompt('Enter new role (admin/user):', currentRole);
            if (!newRole) return;
            const roleLower = newRole.toLowerCase().trim();
            if (!['admin', 'user'].includes(roleLower)) {
                showNotification('Invalid role. Please enter "admin" or "user"', 'error');
                return;
            }
            
            if (roleLower === currentRole.toLowerCase()) {
                showNotification('User already has this role', 'error');
                return;
            }
            
            if (!confirm(`Are you sure you want to change this user's role from "${currentRole}" to "${roleLower}"?`)) {
                return;
            }
            
            const form = new FormData();
            form.append('action', 'updateRole');
            form.append('id', String(userId));
            form.append('role', roleLower);
            
            fetch('/admin/manage-user', {
                method: 'POST',
                credentials: 'same-origin',
                body: form
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    loadUsers();
                    showNotification('User role updated successfully', 'success');
                } else {
                    showNotification(data.message || 'An error occurred', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            });
        }

        // Apply filters
        document.getElementById('statusFilter').addEventListener('change', function() {
            applyFilters();
        });

        document.getElementById('roleFilter').addEventListener('change', function() {
            applyFilters();
        });

        function applyFilters() {
            const searchTerm = document.getElementById('userSearch').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const roleFilter = document.getElementById('roleFilter').value;
            loadUsers(searchTerm, statusFilter, roleFilter);
        }

        // Search with debounce
        const searchInput = document.getElementById('userSearch');
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    applyFilters();
                }, 300);
            });
        }

        // Add User Form Submission
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding User...';
            submitButton.disabled = true;
            
            fetch('/admin/add-user', {
                method: 'POST',
                credentials: 'same-origin',
                body: formData
            })
            .then(response => {
                // Always try to parse JSON, even if response is not ok
                return response.text().then(text => {
                    try {
                        return { json: JSON.parse(text), ok: response.ok };
                    } catch (e) {
                        // If parsing fails, operation might have succeeded anyway
                        console.warn('Response parsing failed:', e);
                        return { json: null, ok: false, text: text };
                    }
                });
            })
            .then(({ json: data, ok, text }) => {
                if (data && data.success) {
                    showNotification('Success! User created successfully.', 'success');
                    document.getElementById('addUserModal').style.display = 'none';
                    this.reset();
                    // Refresh users list to show new user
                    const searchTerm = document.getElementById('userSearch').value;
                    const statusFilter = document.getElementById('statusFilter').value;
                    const roleFilter = document.getElementById('roleFilter').value;
                    loadUsers(searchTerm, statusFilter, roleFilter);
                } else if (data && !data.success) {
                    // Even if response says failed, refresh to check actual state
                    const searchTerm = document.getElementById('userSearch').value;
                    const statusFilter = document.getElementById('statusFilter').value;
                    const roleFilter = document.getElementById('roleFilter').value;
                    loadUsers(searchTerm, statusFilter, roleFilter);
                    showNotification(data.message || 'User may have been created. Refreshed list.', 'info');
                } else {
                    // Parsing failed - refresh to check actual state
                    const searchTerm = document.getElementById('userSearch').value;
                    const statusFilter = document.getElementById('statusFilter').value;
                    const roleFilter = document.getElementById('roleFilter').value;
                    loadUsers(searchTerm, statusFilter, roleFilter);
                    showNotification('Refreshing list to verify user creation...', 'info');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Always refresh to check actual state
                const searchTerm = document.getElementById('userSearch').value;
                const statusFilter = document.getElementById('statusFilter').value;
                const roleFilter = document.getElementById('roleFilter').value;
                loadUsers(searchTerm, statusFilter, roleFilter);
                showNotification('Refreshing list to verify user creation...', 'info');
            })
            .finally(() => {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });
    </script>
</body>
</html>