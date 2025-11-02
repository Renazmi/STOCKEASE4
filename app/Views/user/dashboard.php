<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - StockEase</title>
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

        .sidebar.collapsed .sidebar-header h1 span {
            opacity: 0;
            width: 0;
            transform: translateX(20px);
        }

        .sidebar.collapsed .sidebar-header h1 i {
            transform: rotate(360deg);
            font-size: 1.8rem;
        }

        .nav-menu {
            margin-top: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 0 15px;
        }

        .nav-link {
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
            cursor: pointer;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: all 0.5s ease;
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00f2fe, #4facfe);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .nav-link.active::after {
            width: 100%;
        }

        .nav-link i {
            width: 30px;
            font-size: 1.2rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .nav-link:hover i {
            transform: translateY(-2px);
            color: #4facfe;
        }

        .nav-link span {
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
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px;
        }

        .table-container table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-container th {
            color: #fff;
            font-weight: 500;
            text-align: left;
            padding: 12px;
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

        .table-container tbody tr:hover {
            transform: translateX(5px);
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
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-logout:hover {
            background: rgba(220, 53, 69, 0.5);
            transform: translateY(-2px);
        }

        .toggle-sidebar {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            cursor: pointer;
            font-size: 1.2rem;
            padding: 8px;
            border-radius: 10px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .toggle-sidebar:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.05);
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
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
        <div class="nav-menu">
            <div class="nav-item">
                <a href="/user/dashboard" class="nav-link active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="/user/inventory" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>Inventory</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="/user/settings" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header glass">
            <div class="left-section">
                <button class="toggle-sidebar" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div style="display: flex; align-items: center; gap: 10px; margin-left: 15px;">
                    <?php if (!empty($currentUser['profile_image']) && trim($currentUser['profile_image']) !== ''): ?>
                        <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: rgba(255, 255, 255, 0.1);">
                            <?php 
                            $config = config('App');
                            $baseUrl = rtrim($config->baseURL, '/');
                            $profileImgUrl = $baseUrl . '/images1/profile/' . trim($currentUser['profile_image']) . '?v=' . time();
                            ?>
                            <img src="<?= esc($profileImgUrl) ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;" onerror="console.error('Failed to load profile image:', this.src); this.style.display='none'; this.nextElementSibling.style.display='flex';">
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
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </div>

        <div class="stats-container">
            <div class="stat-card glass">
                <h3><i class="fas fa-users"></i> Total Users</h3>
                <div class="stat-value" id="totalUsers"><?= esc((string)$totalUsers) ?></div>
            </div>
            <div class="stat-card glass">
                <h3><i class="fas fa-boxes"></i> Total Products</h3>
                <div class="stat-value" id="totalProducts"><?= esc((string)$totalProducts) ?></div>
            </div>
            <div class="stat-card glass">
                <h3><i class="fas fa-exclamation-triangle"></i> Low Stock</h3>
                <div class="stat-value" id="lowStock"><?= esc($lowStockText) ?></div>
            </div>
            <div class="stat-card glass">
                <h3><i class="fas fa-chart-line"></i> Today's Activity</h3>
                <div class="stat-value" id="todayActivity"><?= esc($todayActivityText) ?></div>
            </div>
        </div>

        <div class="recent-activity glass">
            <h2><i class="fas fa-history"></i> Recent Activity</h2>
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

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleSidebar = document.getElementById('toggleSidebar');

        toggleSidebar.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        function logout() {
            if (!confirm('Are you sure you want to log out?')) return;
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

        function sendHeartbeat() {
            fetch('/auth/heartbeat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=heartbeat'
            }).catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', () => {
            sendHeartbeat();
            setInterval(sendHeartbeat, 60000);
        });

        // Helper function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Periodically refresh stats and recent activity to reflect live changes
        function refreshDashboard() {
            // Stats
            fetch('/user/get-statistics', {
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

            // Activity - refresh immediately
            const activityLog = document.getElementById('activityLog');
            if (activityLog) {
                fetch('/user/get-activity', { credentials: 'same-origin' })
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

        document.addEventListener('DOMContentLoaded', function() {
            setInterval(refreshDashboard, 30000);
        });

    </script>
</body>
</html>