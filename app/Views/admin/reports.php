<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - StockEase</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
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

        .admin-nav .nav-link i {
            width: 30px;
            font-size: 1.2rem;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .admin-nav .nav-link span {
            margin-left: 10px;
            opacity: 1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            margin-left: 280px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 1.8rem;
            color: var(--text-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Reports Styles */
        .reports-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .report-card {
            padding: 20px;
            border-radius: 10px;
            transition: var(--transition);
        }

        .report-card:hover {
            transform: translateY(-5px);
        }

        .report-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .report-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .report-title {
            font-size: 1.2rem;
            font-weight: 500;
        }

        .report-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 15px;
        }

        .report-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(90deg, #00f2fe, #4facfe);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #4facfe, #00f2fe);
        }

        .btn-success {
            background: linear-gradient(90deg, #00b09b, #96c93d);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(90deg, #96c93d, #00b09b);
        }

        .btn-danger {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(90deg, #ff4b2b, #ff416c);
        }

        .date-range {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .date-input {
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
        }

        .date-input:focus {
            outline: none;
            border-color: #4facfe;
        }

        @keyframes shimmer {
            0% {
                background-position: -100% 0;
            }
            100% {
                background-position: 100% 0;
            }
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

        .report-stats {
            margin: 15px 0;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-item:last-child {
            border-bottom: none;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .stat-value {
            font-weight: 500;
            color: var(--text-color);
        }

        .stat-value.profit {
            color: #00b09b;
        }

        .report-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 15px;
            font-size: 0.9rem;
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
    <div class="sidebar">
        <div class="sidebar-header">
            <h1>
                <i class="fas fa-boxes"></i>
                <span>StockEase</span>
            </h1>
        </div>
        <nav class="admin-nav">
            <ul>
                <li>
                    <a href="/admin/dashboard" class="nav-link">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/dashboard?view=manage_users" class="nav-link">
                        <i class="fas fa-users"></i>
                        <span>Manage Users</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/inventory" class="nav-link">
                        <i class="fas fa-boxes"></i>
                        <span>Inventory</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/reports" class="nav-link active">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/settings" class="nav-link">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li>
                    <a href="/auth/logout" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1 class="page-title">Reports</h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php if (!empty($currentUser['profile_image'])): ?>
                        <img src="<?= base_url('images1/profile/' . $currentUser['profile_image'] . '?v=' . time()) ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <i class="fas fa-user" style="display:none; color: rgba(255, 255, 255, 0.7);"></i>
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                </div>
                <span><?php echo htmlspecialchars($currentUser['username']); ?></span>
            </div>
        </div>

        <!-- Date Range Selector -->
        <div class="date-range glass" style="padding: 15px; margin-bottom: 20px;">
            <div>
                <label for="startDate">Start Date</label>
                <input type="date" id="startDate" class="date-input">
            </div>
            <div>
                <label for="endDate">End Date</label>
                <input type="date" id="endDate" class="date-input">
            </div>
            <button class="btn btn-primary" onclick="generateReports()">
                <i class="fas fa-sync"></i> Generate Reports
            </button>
            <button class="btn btn-danger" onclick="resetReports()" title="Reset all reports data for selected date range">
                <i class="fas fa-trash"></i> Reset Reports
            </button>
        </div>

        <!-- Reports Grid -->
        <div class="reports-container">
            <!-- Sales Summary Report -->
            <div class="report-card glass">
                <div class="report-header">
                    <div class="report-icon" style="background: linear-gradient(135deg, #00f2fe, #4facfe);">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 class="report-title">Sales Summary</h3>
                </div>
                <div class="report-stats">
                    <div class="stat-item">
                        <span class="stat-label">Total Sales</span>
                        <span class="stat-value" id="totalSalesValue">₱0.00</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Average Daily Sales</span>
                        <span class="stat-value" id="avgSalesValue">₱0.00</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total Items Sold</span>
                        <span class="stat-value" id="totalItemsSoldValue">0</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn btn-primary" onclick="generateSalesSummary()">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
            </div>

            <!-- Item Movement Report -->
            <div class="report-card glass">
                <div class="report-header">
                    <div class="report-icon" style="background: linear-gradient(135deg, #00b09b, #96c93d);">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3 class="report-title">Item Movement</h3>
                </div>
                <div class="report-stats">
                    <div class="stat-item">
                        <span class="stat-label">Items In</span>
                        <span class="stat-value" id="itemsInValue">0</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Items Out</span>
                        <span class="stat-value" id="itemsOutValue">0</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Net Movement</span>
                        <span class="stat-value" id="netMovementValue">0</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn btn-primary" onclick="generateMovementReport()">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
            </div>

            <!-- Profit Analysis Report -->
            <div class="report-card glass">
                <div class="report-header">
                    <div class="report-icon" style="background: linear-gradient(135deg, #ff416c, #ff4b2b);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3 class="report-title">Profit Analysis</h3>
                </div>
                <div class="report-stats">
                    <div class="stat-item">
                        <span class="stat-label">Total Revenue</span>
                        <span class="stat-value" id="totalRevenueValue">₱0.00</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Total Cost</span>
                        <span class="stat-value" id="totalCostValue">₱0.00</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Net Profit</span>
                        <span class="stat-value profit" id="netProfitValue">₱0.00</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn btn-primary" onclick="generateProfitReport()">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
            </div>

            <!-- Sales Statistics Report -->
            <div class="report-card glass">
                <div class="report-header">
                    <div class="report-icon" style="background: linear-gradient(135deg, #8e2de2, #4a00e0);">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="report-title">Sales Statistics</h3>
                </div>
                <div class="report-stats">
                    <div class="stat-item">
                        <span class="stat-label">Best Selling Item</span>
                        <span class="stat-value" id="bestSellingValue">N/A (0 units)</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Highest Revenue</span>
                        <span class="stat-value" id="highestRevenueValue">N/A (₱0.00)</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Highest Profit</span>
                        <span class="stat-value" id="highestProfitValue">N/A (₱0.00)</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn btn-primary" onclick="generateStatsReport()">
                        <i class="fas fa-download"></i> Download
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set default date range to last 30 days
        function setDefaultDateRange() {
            const endDate = new Date();
            const startDate = new Date();
            startDate.setDate(startDate.getDate() - 30);

            document.getElementById('startDate').value = startDate.toISOString().split('T')[0];
            document.getElementById('endDate').value = endDate.toISOString().split('T')[0];
        }

        // Load reports (fetch live stats and update display only - NO downloads)
        function loadReports() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                return;
            }

            const toCurrency = (num) => {
                const n = Number(num || 0);
                return '₱' + n.toFixed(2);
            };

            fetch('/admin/get-report-stats', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ start: startDate, end: endDate })
            }).then(r => r.ok ? r.json() : Promise.reject()).then(d => {
                if (!d || !d.success) throw new Error(d && d.message ? d.message : 'Failed');
                
                // Update display only
                const s = d.sales || {}; const m = d.movement || {};
                document.getElementById('totalSalesValue').textContent = toCurrency(s.totalSales);
                document.getElementById('avgSalesValue').textContent = toCurrency(s.avgDailySales);
                document.getElementById('totalItemsSoldValue').textContent = String(s.totalItemsSold || 0);
                document.getElementById('itemsInValue').textContent = String(m.itemsIn || 0);
                document.getElementById('itemsOutValue').textContent = String(m.itemsOut || 0);
                const netMovement = m.netMovement || 0;
                const netMovementEl = document.getElementById('netMovementValue');
                netMovementEl.textContent = String(netMovement);
                // Add color indicator: green for positive, red for negative
                if (netMovement > 0) {
                    netMovementEl.style.color = '#00b09b';
                } else if (netMovement < 0) {
                    netMovementEl.style.color = '#ff416c';
                } else {
                    netMovementEl.style.color = '';
                }

                const p = d.profit || {}; const st = d.stats || {};
                document.getElementById('totalRevenueValue').textContent = toCurrency(p.totalRevenue || 0);
                document.getElementById('totalCostValue').textContent = toCurrency(p.totalCost || 0);
                document.getElementById('netProfitValue').textContent = toCurrency(p.netProfit || 0);
                const bs = st.bestSelling || { name: 'N/A', units: 0 };
                const hr = st.highestRevenue || { name: 'N/A', revenue: 0 };
                const hp = st.highestProfit || { name: 'N/A', profit: 0 };
                document.getElementById('bestSellingValue').textContent = `${bs.name || 'N/A'} (${Number(bs.units||0)} units)`;
                document.getElementById('highestRevenueValue').textContent = `${hr.name || 'N/A'} (${toCurrency(hr.revenue||0)})`;
                document.getElementById('highestProfitValue').textContent = `${hp.name || 'N/A'} (${toCurrency(hp.profit||0)})`;
            }).catch(err => {
                console.error('Error loading reports:', err);
            });
        }

        // Generate all reports (fetch live stats, update display, AND download all Excel files)
        function generateReports() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }

            const toCurrency = (num) => {
                const n = Number(num || 0);
                return '₱' + n.toFixed(2);
            };

            fetch('/admin/get-report-stats', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ start: startDate, end: endDate })
            }).then(r => r.ok ? r.json() : Promise.reject()).then(d => {
                if (!d || !d.success) throw new Error(d && d.message ? d.message : 'Failed');
                
                // Update display
                const s = d.sales || {}; const m = d.movement || {};
                document.getElementById('totalSalesValue').textContent = toCurrency(s.totalSales);
                document.getElementById('avgSalesValue').textContent = toCurrency(s.avgDailySales);
                document.getElementById('totalItemsSoldValue').textContent = String(s.totalItemsSold || 0);
                document.getElementById('itemsInValue').textContent = String(m.itemsIn || 0);
                document.getElementById('itemsOutValue').textContent = String(m.itemsOut || 0);
                const netMovement = m.netMovement || 0;
                const netMovementEl = document.getElementById('netMovementValue');
                netMovementEl.textContent = String(netMovement);
                // Add color indicator: green for positive, red for negative
                if (netMovement > 0) {
                    netMovementEl.style.color = '#00b09b';
                } else if (netMovement < 0) {
                    netMovementEl.style.color = '#ff416c';
                } else {
                    netMovementEl.style.color = '';
                }

                const p = d.profit || {}; const st = d.stats || {};
                document.getElementById('totalRevenueValue').textContent = toCurrency(p.totalRevenue || 0);
                document.getElementById('totalCostValue').textContent = toCurrency(p.totalCost || 0);
                document.getElementById('netProfitValue').textContent = toCurrency(p.netProfit || 0);
                const bs = st.bestSelling || { name: 'N/A', units: 0 };
                const hr = st.highestRevenue || { name: 'N/A', revenue: 0 };
                const hp = st.highestProfit || { name: 'N/A', profit: 0 };
                document.getElementById('bestSellingValue').textContent = `${bs.name || 'N/A'} (${Number(bs.units||0)} units)`;
                document.getElementById('highestRevenueValue').textContent = `${hr.name || 'N/A'} (${toCurrency(hr.revenue||0)})`;
                document.getElementById('highestProfitValue').textContent = `${hp.name || 'N/A'} (${toCurrency(hp.profit||0)})`;

                // Generate and download all 4 Excel files
                const generatedOn = new Date().toLocaleString();

                // 1. Sales Summary Report
                const salesSummaryData = [
                    ['StockEase - Sales Summary Report'],
                    [''],
                    ['Date Range:', `${startDate} to ${endDate}`],
                    ['Generated On:', generatedOn],
                    [''],
                    ['Metric', 'Value'],
                    ['Total Sales', toCurrency(s.totalSales)],
                    ['Average Daily Sales', toCurrency(s.avgDailySales)],
                    ['Total Items Sold', String(s.totalItemsSold || 0)],
                    [''],
                    ['Summary'],
                    ['This report shows the total sales, average daily sales, and total items sold'],
                    ['for the selected date range.']
                ];
                downloadExcelFile(`sales_summary_${startDate}_to_${endDate}.xlsx`, salesSummaryData, 'Sales Summary');

                // Small delay to prevent browser blocking multiple downloads
                setTimeout(() => {
                    // 2. Item Movement Report
                    const movementData = [
                        ['StockEase - Item Movement Report'],
                        [''],
                        ['Date Range:', `${startDate} to ${endDate}`],
                        ['Generated On:', generatedOn],
                        [''],
                        ['Metric', 'Value'],
                        ['Items In', m.itemsIn || 0],
                        ['Items Out', m.itemsOut || 0],
                        ['Net Movement', m.netMovement || 0],
                        [''],
                        ['Movement Analysis'],
                        ['Items In represents stock additions during the period.'],
                        ['Items Out represents items sold during the period.'],
                        ['Net Movement shows the difference (In - Out).']
                    ];
                    downloadExcelFile(`item_movement_${startDate}_to_${endDate}.xlsx`, movementData, 'Item Movement');
                }, 300);

                setTimeout(() => {
                    // 3. Profit Analysis Report
                    const profitMargin = (p.totalRevenue || 0) > 0 ? (((p.netProfit || 0) / (p.totalRevenue || 1)) * 100).toFixed(2) : '0.00';
                    const profitData = [
                        ['StockEase - Profit Analysis Report'],
                        [''],
                        ['Date Range:', `${startDate} to ${endDate}`],
                        ['Generated On:', generatedOn],
                        [''],
                        ['Metric', 'Value'],
                        ['Total Revenue', `₱${parseFloat(p.totalRevenue || 0).toFixed(2)}`],
                        ['Total Cost', `₱${parseFloat(p.totalCost || 0).toFixed(2)}`],
                        ['Net Profit', `₱${parseFloat(p.netProfit || 0).toFixed(2)}`],
                        ['Profit Margin', `${profitMargin}%`],
                        [''],
                        ['Profit Analysis'],
                        ['This report shows the revenue, cost, and profit for the selected period.'],
                        ['Profit Margin is calculated as (Net Profit / Total Revenue) × 100%.']
                    ];
                    downloadExcelFile(`profit_analysis_${startDate}_to_${endDate}.xlsx`, profitData, 'Profit Analysis');
                }, 600);

                setTimeout(() => {
                    // 4. Sales Statistics Report
                    const statsData = [
                        ['StockEase - Sales Statistics Report'],
                        [''],
                        ['Date Range:', `${startDate} to ${endDate}`],
                        ['Generated On:', generatedOn],
                        [''],
                        ['Statistic', 'Item Name', 'Value'],
                        ['Best Selling Item', bs.name || 'N/A', `${bs.units || 0} units`],
                        ['Highest Revenue Item', hr.name || 'N/A', `₱${parseFloat(hr.revenue || 0).toFixed(2)}`],
                        ['Highest Profit Item', hp.name || 'N/A', `₱${parseFloat(hp.profit || 0).toFixed(2)}`],
                        [''],
                        ['Notes'],
                        ['Best Selling Item: The item with the highest quantity sold.'],
                        ['Highest Revenue Item: The item generating the most revenue.'],
                        ['Highest Profit Item: The item with the highest profit margin.']
                    ];
                    downloadExcelFile(`sales_statistics_${startDate}_to_${endDate}.xlsx`, statsData, 'Sales Statistics');
                }, 900);
            }).catch(err => {
                alert('Error generating reports' + (err && err.message ? ': ' + err.message : ''));
            });
        }

        // Helper function to download Excel file
        function downloadExcelFile(filename, data, sheetName = 'Sheet1') {
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet(data);
            XLSX.utils.book_append_sheet(wb, ws, sheetName);
            XLSX.writeFile(wb, filename);
        }

        // Helper function to extract numeric value from currency string
        function extractNumericValue(value) {
            if (typeof value === 'string') {
                // Remove currency symbol and commas, extract number
                const numStr = value.replace(/[₱,]/g, '').trim();
                const num = parseFloat(numStr);
                return isNaN(num) ? 0 : num;
            }
            return typeof value === 'number' ? value : 0;
        }

        // Sales Summary Report
        function generateSalesSummary() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }

            const totalSales = document.getElementById('totalSalesValue').textContent;
            const avgSales = document.getElementById('avgSalesValue').textContent;
            const totalItems = document.getElementById('totalItemsSoldValue').textContent;
            const generatedOn = new Date().toLocaleString();

            const data = [
                ['StockEase - Sales Summary Report'],
                [''],
                ['Date Range:', `${startDate} to ${endDate}`],
                ['Generated On:', generatedOn],
                [''],
                ['Metric', 'Value'],
                ['Total Sales', totalSales],
                ['Average Daily Sales', avgSales],
                ['Total Items Sold', totalItems],
                [''],
                ['Summary'],
                ['This report shows the total sales, average daily sales, and total items sold'],
                ['for the selected date range.']
            ];

            downloadExcelFile(`sales_summary_${startDate}_to_${endDate}.xlsx`, data, 'Sales Summary');
        }

        // Item Movement Report
        function generateMovementReport() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }

            // Fetch detailed movement data
            fetch('/admin/get-report-stats', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ start: startDate, end: endDate })
            }).then(r => r.ok ? r.json() : Promise.reject()).then(d => {
                if (!d || !d.success) throw new Error(d && d.message ? d.message : 'Failed');
                
                const m = d.movement || {};
                const itemsIn = m.itemsIn || 0;
                const itemsOut = m.itemsOut || 0;
                const netMovement = m.netMovement || 0;
                const generatedOn = new Date().toLocaleString();

                const data = [
                    ['StockEase - Item Movement Report'],
                    [''],
                    ['Date Range:', `${startDate} to ${endDate}`],
                    ['Generated On:', generatedOn],
                    [''],
                    ['Metric', 'Value'],
                    ['Items In', itemsIn],
                    ['Items Out', itemsOut],
                    ['Net Movement', netMovement],
                    [''],
                    ['Movement Analysis'],
                    ['Items In represents stock additions during the period.'],
                    ['Items Out represents items sold during the period.'],
                    ['Net Movement shows the difference (In - Out).']
                ];

                downloadExcelFile(`item_movement_${startDate}_to_${endDate}.xlsx`, data, 'Item Movement');
            }).catch(err => {
                alert('Error generating movement report: ' + (err && err.message ? err.message : 'Unknown error'));
            });
        }

        // Profit Analysis Report
        function generateProfitReport() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }

            // Fetch detailed profit data
            fetch('/admin/get-report-stats', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ start: startDate, end: endDate })
            }).then(r => r.ok ? r.json() : Promise.reject()).then(d => {
                if (!d || !d.success) throw new Error(d && d.message ? d.message : 'Failed');
                
                const p = d.profit || {};
                const totalRevenue = p.totalRevenue || 0;
                const totalCost = p.totalCost || 0;
                const netProfit = p.netProfit || 0;
                const generatedOn = new Date().toLocaleString();

                const profitMargin = totalRevenue > 0 ? ((netProfit / totalRevenue) * 100).toFixed(2) : '0.00';

                const data = [
                    ['StockEase - Profit Analysis Report'],
                    [''],
                    ['Date Range:', `${startDate} to ${endDate}`],
                    ['Generated On:', generatedOn],
                    [''],
                    ['Metric', 'Value'],
                    ['Total Revenue', `₱${parseFloat(totalRevenue).toFixed(2)}`],
                    ['Total Cost', `₱${parseFloat(totalCost).toFixed(2)}`],
                    ['Net Profit', `₱${parseFloat(netProfit).toFixed(2)}`],
                    ['Profit Margin', `${profitMargin}%`],
                    [''],
                    ['Profit Analysis'],
                    ['This report shows the revenue, cost, and profit for the selected period.'],
                    ['Profit Margin is calculated as (Net Profit / Total Revenue) × 100%.']
                ];

                downloadExcelFile(`profit_analysis_${startDate}_to_${endDate}.xlsx`, data, 'Profit Analysis');
            }).catch(err => {
                alert('Error generating profit report: ' + (err && err.message ? err.message : 'Unknown error'));
            });
        }

        // Sales Statistics Report
        function generateStatsReport() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }

            // Fetch detailed stats data
            fetch('/admin/get-report-stats', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ start: startDate, end: endDate })
            }).then(r => r.ok ? r.json() : Promise.reject()).then(d => {
                if (!d || !d.success) throw new Error(d && d.message ? d.message : 'Failed');
                
                const st = d.stats || {};
                const bs = st.bestSelling || { name: 'N/A', units: 0 };
                const hr = st.highestRevenue || { name: 'N/A', revenue: 0 };
                const hp = st.highestProfit || { name: 'N/A', profit: 0 };
                const generatedOn = new Date().toLocaleString();

                const data = [
                    ['StockEase - Sales Statistics Report'],
                    [''],
                    ['Date Range:', `${startDate} to ${endDate}`],
                    ['Generated On:', generatedOn],
                    [''],
                    ['Statistic', 'Item Name', 'Value'],
                    ['Best Selling Item', bs.name || 'N/A', `${bs.units || 0} units`],
                    ['Highest Revenue Item', hr.name || 'N/A', `₱${parseFloat(hr.revenue || 0).toFixed(2)}`],
                    ['Highest Profit Item', hp.name || 'N/A', `₱${parseFloat(hp.profit || 0).toFixed(2)}`],
                    [''],
                    ['Notes'],
                    ['Best Selling Item: The item with the highest quantity sold.'],
                    ['Highest Revenue Item: The item generating the most revenue.'],
                    ['Highest Profit Item: The item with the highest profit margin.']
                ];

                downloadExcelFile(`sales_statistics_${startDate}_to_${endDate}.xlsx`, data, 'Sales Statistics');
            }).catch(err => {
                alert('Error generating statistics report: ' + (err && err.message ? err.message : 'Unknown error'));
            });
        }

        // Reset reports function
        function resetReports() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates');
                return;
            }

            const proceed = confirm(`Reset all reports data from ${startDate} to ${endDate}? This will delete all sales and stock additions in this date range.`);
            if (!proceed) return;

            const pwd = prompt('Enter admin password to confirm:');
            if (!pwd) return;

            // Show loading state
            const notification = document.createElement('div');
            notification.style.cssText = 'position: fixed; top: 20px; right: 20px; padding: 15px 25px; background: linear-gradient(90deg, #ff416c, #ff4b2b); color: white; border-radius: 8px; z-index: 10000;';
            notification.textContent = 'Resetting reports data...';
            document.body.appendChild(notification);

            fetch('/admin/reset-reports', {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ 
                    start: startDate, 
                    end: endDate, 
                    password: pwd 
                })
            }).then(r => r.ok ? r.json() : Promise.reject(new Error('Failed to reset'))).then(res => {
                notification.remove();
                if (res && res.success) {
                    // Show success notification
                    const successNotif = document.createElement('div');
                    successNotif.style.cssText = 'position: fixed; top: 20px; right: 20px; padding: 15px 25px; background: linear-gradient(90deg, #00b09b, #96c93d); color: white; border-radius: 8px; z-index: 10000; animation: slideIn 0.3s ease-out;';
                    successNotif.textContent = 'Reports data reset successfully';
                    document.body.appendChild(successNotif);
                    
                    setTimeout(() => {
                        successNotif.style.animation = 'slideOut 0.3s ease-out';
                        setTimeout(() => successNotif.remove(), 300);
                    }, 2000);

                    // Refresh reports immediately
                    loadReports();
                } else {
                    alert(res && res.message ? res.message : 'Reset failed');
                }
            }).catch(error => {
                notification.remove();
                console.error('Reset error:', error);
                alert('Reset failed: ' + (error.message || 'Network error'));
            });
        }

        // Initialize default date range and load reports
        setDefaultDateRange();
        document.addEventListener('DOMContentLoaded', () => {
            loadReports(); // Only update display, no downloads
            const s = document.getElementById('startDate');
            const e = document.getElementById('endDate');
            s && s.addEventListener('change', loadReports); // Only update display when dates change
            e && e.addEventListener('change', loadReports); // Only update display when dates change
        });

        // Confirm logout on any logout link and redirect properly
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href*="logout"]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent default navigation
                    if (!confirm('Are you sure you want to log out?')) {
                        return;
                    }
                    // Call logout then redirect to http://localhost:8080/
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
    </script>
</body>
</html>
