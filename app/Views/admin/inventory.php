<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - StockEase</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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

        /* Inventory Styles */
        .inventory-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 10px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 5px;
            color: rgba(255, 255, 255, 0.7);
        }

        .filter-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        /* Force selects to use black text on white */
        select.filter-input {
            background: #fff;
            color: #000;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }
        select.filter-input:focus {
            outline: none;
            border-color: #4facfe;
            background: #fff;
        }

        .filter-input:focus {
            outline: none;
            border-color: #4facfe;
        }

        .inventory-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .inventory-table th,
        .inventory-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .inventory-table th {
            font-weight: 500;
            color: rgba(255, 255, 255, 0.7);
            background: rgba(255, 255, 255, 0.05);
        }

        .inventory-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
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

        .btn-danger {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(90deg, #ff4b2b, #ff416c);
        }

        .btn-success {
            background: linear-gradient(90deg, #00b09b, #96c93d);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(90deg, #96c93d, #00b09b);
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.9);
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }

        .modal-content h2 {
            color: var(--text-color);
            margin-bottom: 20px;
            font-size: 1.5rem;
            text-align: center;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            color: var(--text-color);
            font-size: 24px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .close:hover {
            color: #ff416c;
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-color);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        /* Only apply white bg/black text to SELECT form controls */
        select.form-control {
            background: #fff;
            color: #000;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }
        select.form-control:focus {
            outline: none;
            border-color: #4facfe;
            background: #fff;
        }
        /* Options styling */
        select.filter-input option,
        select.form-control option {
            color: #000;
            background: #fff;
        }

        .form-control:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 2px rgba(79, 172, 254, 0.2);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Notification Styles */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-size: 0.9rem;
            z-index: 1001;
            animation: slideIn 0.3s ease-out;
        }

        .notification.success {
            background: linear-gradient(90deg, #00b09b, #96c93d);
        }

        .notification.error {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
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

        @keyframes shimmer {
            0% {
                background-position: -100% 0;
            }
            100% {
                background-position: 100% 0;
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
                    <a href="/admin/inventory" class="nav-link active">
                        <i class="fas fa-boxes"></i>
                        <span>Inventory</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/reports" class="nav-link">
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
            <h1 class="page-title">Inventory Management</h1>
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

        <div class="inventory-container glass">
            <div class="filters">
                <div class="filter-group">
                    <label>Search</label>
                    <input type="text" class="filter-input" id="searchInput" placeholder="Search items...">
                </div>
                <div class="filter-group">
                    <label>Category</label>
                    <select class="filter-input" id="categoryFilter">
                        <option value="">All Categories</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Stock Status</label>
                    <select class="filter-input" id="stockFilter">
                        <option value="">All</option>
                        <option value="low">Low Stock</option>
                        <option value="out">Out of Stock</option>
                        <option value="in">In Stock</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Sort By</label>
                    <select class="filter-input" id="sortFilter">
                        <option value="name">Name</option>
                        <option value="stock">Stock</option>
                        <option value="price">Price</option>
                        <option value="date">Date Added</option>
                    </select>
                </div>
            </div>

            <button class="btn btn-success" onclick="window.openAddModal()">
                <i class="fas fa-plus"></i>
                Add New Item
            </button>

            <table class="inventory-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Cost Price</th>
                        <th>Sell Price</th>
                        <th>Added By</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody">
                    <!-- Items will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="itemModal" class="modal">
        <div class="modal-content glass">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Add New Item</h2>
            <form id="itemForm">
                <input type="hidden" id="itemId">
                <div class="form-group">
                    <label for="name">Item Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input list="categoryList" id="category" name="category" class="form-control" placeholder="Type or select a category" required>
                    <datalist id="categoryList"></datalist>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" class="form-control" min="0" required>
                </div>
                <div class="form-group">
                    <label for="cost_price">Cost Price (₱) - Purchase/Buy Price</label>
                    <input type="number" id="cost_price" name="cost_price" class="form-control" min="0" step="0.01" placeholder="How much you bought each piece">
                </div>
                <div class="form-group">
                    <label for="price">Sell Price (₱) - Selling Price</label>
                    <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" onclick="window.closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Heartbeat: mark current user as online periodically
        function sendHeartbeat() {
            fetch('/auth/heartbeat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'action=heartbeat'
            }).catch(() => {});
        }
        document.addEventListener('DOMContentLoaded', function() {
            sendHeartbeat();
            setInterval(sendHeartbeat, 60000);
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

        // Global variables
        let currentItems = [];
        const modal = document.getElementById('itemModal');
        const itemForm = document.getElementById('itemForm');
        const modalTitle = document.getElementById('modalTitle');
        const closeBtn = document.querySelector('.close');

        // Event Listeners
        document.addEventListener('DOMContentLoaded', () => {
            fetchItems();
            
            // Close modal when clicking the close button
            closeBtn.addEventListener('click', window.closeModal);
            
            // Close modal when clicking outside
            window.addEventListener('click', (event) => {
                const sellModalEl = document.getElementById('sellModal');
                const addStockModalEl = document.getElementById('addStockModal');
                
                if (event.target === modal) {
                    window.closeModal();
                }
                if (sellModalEl && event.target === sellModalEl) {
                    window.closeSellModal();
                }
                if (addStockModalEl && event.target === addStockModalEl) {
                    window.closeAddStockModal();
                }
            });
            
            // Form submission
            itemForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(itemForm);
                const data = Object.fromEntries(formData.entries());
                
                if (document.getElementById('itemId').value) {
                    await updateItem(data);
                } else {
                    await addItem(data);
                }
            });
        });

        // Fetch and display items
        async function fetchItems() {
            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=get_items'
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    currentItems = data.items || [];
                    filterAndDisplayItems();
                    populateCategories();
                } else {
                    showNotification(data.message || 'Error fetching items', 'error');
                    currentItems = [];
                    filterAndDisplayItems();
                }
            } catch (error) {
                console.error('Fetch items error:', error);
                showNotification('Error fetching items: ' + error.message, 'error');
                currentItems = [];
                filterAndDisplayItems();
            }
        }

        // Display items in the table
        function displayItems(items) {
            const tbody = document.querySelector('#inventoryTableBody');
            if (!tbody) return;
            tbody.innerHTML = '';

            if (!items || items.length === 0) {
                const tr = document.createElement('tr');
                tr.innerHTML = '<td colspan="8" style="text-align: center; padding: 20px;">No items found</td>';
                tbody.appendChild(tr);
                return;
            }

            items.forEach(item => {
                const tr = document.createElement('tr');
                const stock = parseInt(item.stock) || 0;
                const isOutOfStock = stock <= 0;
                const costPrice = parseFloat(item.cost_price || 0);
                const sellPrice = parseFloat(item.price || 0);
                tr.innerHTML = `
                    <td>${escapeHtml(item.name || '')}</td>
                    <td>${escapeHtml(item.category || '')}</td>
                    <td>${stock}</td>
                    <td>${costPrice > 0 ? '₱' + costPrice.toFixed(2) : 'N/A'}</td>
                    <td>₱${sellPrice.toFixed(2)}</td>
                    <td>
                        <div class="user-info-details">
                            <span class="user-name">${escapeHtml(item.added_by_name || 'Unknown')}</span>
                        </div>
                    </td>
                    <td>${item.created_at ? new Date(item.created_at).toLocaleDateString() : 'N/A'}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-primary" onclick="window.editItem(${item.id})" title="Edit Item">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-success" onclick="window.openSellModal(${item.id})" title="Sell Item" ${isOutOfStock ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <button class="btn btn-success" onclick="window.openAddStockModal(${item.id})" title="Add Stock">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button class="btn btn-danger" onclick="window.deleteItem(${item.id})" title="Delete Item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Helper function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Filters and sorting
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const stockFilter = document.getElementById('stockFilter');
        const sortFilter = document.getElementById('sortFilter');

        function filterAndDisplayItems() {
            let items = Array.isArray(currentItems) ? [...currentItems] : [];
            const searchTerm = (searchInput?.value || '').toLowerCase();
            const category = categoryFilter?.value || '';
            const stockStatus = stockFilter?.value || '';
            const sortBy = sortFilter?.value || 'name';

            // Filter
            items = items.filter(item => {
                const nameMatch = !searchTerm || (item.name || '').toLowerCase().includes(searchTerm);
                const categoryMatch = !category || item.category === category;
                let stockMatch = true;
                const stock = parseInt(item.stock, 10) || 0;
                if (stockStatus === 'low') stockMatch = stock <= 10 && stock > 0;
                if (stockStatus === 'out') stockMatch = stock === 0;
                if (stockStatus === 'in') stockMatch = stock > 0;
                return nameMatch && categoryMatch && stockMatch;
            });

            // Sort
            items.sort((a, b) => {
                if (sortBy === 'name') return String(a.name).localeCompare(String(b.name));
                if (sortBy === 'stock') return (parseInt(a.stock, 10)||0) - (parseInt(b.stock, 10)||0);
                if (sortBy === 'price') return (parseFloat(a.price)||0) - (parseFloat(b.price)||0);
                if (sortBy === 'date') return new Date(a.created_at) - new Date(b.created_at);
                return 0;
            });

            displayItems(items);
        }

        // Hook up filter events
        document.addEventListener('DOMContentLoaded', () => {
            searchInput && searchInput.addEventListener('input', filterAndDisplayItems);
            categoryFilter && categoryFilter.addEventListener('change', filterAndDisplayItems);
            stockFilter && stockFilter.addEventListener('change', filterAndDisplayItems);
            sortFilter && sortFilter.addEventListener('change', filterAndDisplayItems);
        });

        function populateCategories() {
            // Build from current items
            const categories = Array.from(new Set((currentItems || []).map(i => i.category).filter(Boolean))).sort();
            const catFilter = document.getElementById('categoryFilter');
            if (catFilter) {
                const current = catFilter.value;
                catFilter.innerHTML = '<option value="">All Categories</option>' + categories.map(c => `<option value="${c}">${c}</option>`).join('');
                // Preserve selection if possible
                if ([...catFilter.options].some(o => o.value === current)) catFilter.value = current;
            }
            const dataList = document.getElementById('categoryList');
            if (dataList) {
                dataList.innerHTML = categories.map(c => `<option value="${c}"></option>`).join('');
            }
        }

        // Add new item
        async function addItem(formData) {
            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'add',
                        ...formData
                    })
                });

                // Always try to parse JSON, even if response is not ok
                let data;
                try {
                    const text = await response.text();
                    data = JSON.parse(text);
                } catch (e) {
                    // If parsing fails, try to refresh anyway (operation might have succeeded)
                    console.warn('Response parsing failed, refreshing items list anyway:', e);
                    window.closeModal();
                    await fetchItems();
                    showNotification('Item may have been added. Refreshing list...', 'success');
                    return;
                }

                if (data.success) {
                    showNotification('Item added successfully', 'success');
                    window.closeModal();
                    // Always refresh items list to ensure consistency - this ensures instant update
                    await fetchItems();
                } else {
                    showNotification(data.message || 'Failed to add item', 'error');
                    // Even on error, refresh to check if item was actually added
                    await fetchItems();
                }
            } catch (error) {
                console.error('Add item error:', error);
                // Always refresh to check actual state
                window.closeModal();
                await fetchItems();
                showNotification('Refreshing list to verify item addition...', 'success');
            }
        }

        // Edit item - make it global for onclick handler
        window.editItem = async function(id) {
            // Always fetch fresh data from server to ensure we have the latest item info
            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=get_items`
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                if (data.success && data.items) {
                    currentItems = data.items;
                    const item = currentItems.find(i => String(i.id) === String(id) || Number(i.id) === Number(id));
                    
                    if (!item) {
                        showNotification('Item not found. Please refresh the page.', 'error');
                        return;
                    }

                    document.getElementById('itemId').value = item.id;
                    document.getElementById('name').value = item.name || '';
                    document.getElementById('category').value = item.category || '';
                    document.getElementById('stock').value = item.stock || 0;
                    document.getElementById('cost_price').value = item.cost_price || 0;
                    document.getElementById('price').value = item.price || 0;
                    // Description field removed - not editable

                    modalTitle.textContent = 'Edit Item';
                    modal.style.display = 'block';
                } else {
                    showNotification('Error loading item data', 'error');
                }
            } catch (e) {
                console.error('Error fetching items:', e);
                showNotification('Error loading item data', 'error');
            }
        };

        // Update item
        async function updateItem(formData) {
            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'edit',
                        id: document.getElementById('itemId').value,
                        ...formData
                    })
                });

                // Always try to parse JSON, even if response is not ok
                let data;
                try {
                    const text = await response.text();
                    data = JSON.parse(text);
                } catch (e) {
                    // If parsing fails, try to refresh anyway (operation might have succeeded)
                    console.warn('Response parsing failed, refreshing items list anyway:', e);
                    window.closeModal();
                    await fetchItems();
                    showNotification('Item may have been updated. Refreshing list...', 'success');
                    return;
                }

                if (data.success) {
                    showNotification('Item updated successfully', 'success');
                    window.closeModal();
                    // Always refresh items list to ensure consistency
                    await fetchItems();
                } else {
                    showNotification(data.message || 'Failed to update item', 'error');
                }
            } catch (error) {
                console.error('Update item error:', error);
                // Always refresh to check actual state
                window.closeModal();
                await fetchItems();
                showNotification('Refreshing list to verify item update...', 'success');
            }
        }

        // Delete item - make it global for onclick handler
        window.deleteItem = async function(id) {
            if (!confirm('Are you sure you want to delete this item?')) return;

            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'delete',
                        id: id
                    })
                });

                // Always try to parse JSON, even if response is not ok
                let data;
                try {
                    const text = await response.text();
                    data = JSON.parse(text);
                } catch (e) {
                    // If parsing fails, try to refresh anyway (operation might have succeeded)
                    console.warn('Response parsing failed, refreshing items list anyway:', e);
                    await fetchItems();
                    showNotification('Item may have been deleted. Refreshing list...', 'success');
                    return;
                }

                if (data.success) {
                    showNotification('Item deleted successfully', 'success');
                    // Always refresh items list to ensure consistency
                    await fetchItems();
                } else {
                    showNotification(data.message || 'Failed to delete item', 'error');
                }
            } catch (error) {
                console.error('Delete error:', error);
                // Always refresh to check actual state
                await fetchItems();
                showNotification('Refreshing list to verify deletion...', 'success');
            }
        };

        // Modal functions - make them global for onclick handlers
        window.openAddModal = function() {
            itemForm.reset();
            document.getElementById('itemId').value = '';
            modalTitle.textContent = 'Add New Item';
            modal.style.display = 'block';
        };

        window.closeModal = function() {
            modal.style.display = 'none';
            itemForm.reset();
        };

        // Notification function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        // Sell Modal
        let sellModal = document.createElement('div');
        sellModal.id = 'sellModal';
        sellModal.className = 'modal';
        sellModal.innerHTML = `
            <div class="modal-content glass">
                <span class="close" onclick="window.closeSellModal()">&times;</span>
                <h2>Sell Item</h2>
                <form id="sellForm">
                    <input type="hidden" id="sellItemId">
                    <div class="form-group">
                        <label>Item</label>
                        <input type="text" id="sellItemName" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label>Current Stock</label>
                        <input type="number" id="sellCurrentStock" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label>Pieces to Sell</label>
                        <input type="number" id="sellQuantity" class="form-control" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Price Each (₱)</label>
                        <input type="number" id="sellPriceEach" class="form-control" min="0" step="0.01" required readonly>
                    </div>
                    <div class="form-group">
                        <label>Total Price (₱)</label>
                        <input type="number" id="sellTotalPrice" class="form-control" min="0" step="0.01" readonly>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">Confirm Sale</button>
                        <button type="button" class="btn btn-secondary" onclick="window.closeSellModal()">Cancel</button>
                    </div>
                </form>
            </div>`;
        document.body.appendChild(sellModal);

        // Make functions global for onclick handlers
        window.openSellModal = async function(id) {
            // Always fetch fresh data from server to ensure we have the latest item info
            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=get_items`
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                if (data.success && data.items) {
                    currentItems = data.items;
                    const item = currentItems.find(i => String(i.id) === String(id) || Number(i.id) === Number(id));
                    
                    if (!item) {
                        showNotification('Item not found. Please refresh the page.', 'error');
                        return;
                    }
                    
                    if (parseInt(item.stock) <= 0) {
                        showNotification('Item is out of stock', 'error');
                        return;
                    }
                    
                    document.getElementById('sellItemId').value = item.id;
                    document.getElementById('sellItemName').value = item.name;
                    document.getElementById('sellCurrentStock').value = item.stock;
                    document.getElementById('sellQuantity').value = '';
                    document.getElementById('sellQuantity').max = item.stock;
                    document.getElementById('sellPriceEach').value = parseFloat(item.price).toFixed(2);
                    document.getElementById('sellTotalPrice').value = '';
                    const sellModalEl = document.getElementById('sellModal');
                    if (sellModalEl) sellModalEl.style.display = 'block';
                } else {
                    showNotification('Error loading item data', 'error');
                }
            } catch (e) {
                console.error('Error fetching items:', e);
                showNotification('Error loading item data', 'error');
            }
        };

        window.closeSellModal = function() {
            const sellModalEl = document.getElementById('sellModal');
            if (sellModalEl) sellModalEl.style.display = 'none';
            const sellForm = document.getElementById('sellForm');
            if (sellForm) sellForm.reset();
        };

        document.addEventListener('DOMContentLoaded', () => {
            const qty = document.getElementById('sellQuantity');
            const price = document.getElementById('sellPriceEach');
            const total = document.getElementById('sellTotalPrice');
            const recalc = () => {
                const q = parseInt(qty.value || '0', 10);
                const p = parseFloat(price.value || '0');
                total.value = (q * p).toFixed(2);
            };
            qty && qty.addEventListener('input', recalc);
            price && price.addEventListener('input', recalc);

            const sellForm = document.getElementById('sellForm');
            sellForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('sellItemId').value;
                const quantity = document.getElementById('sellQuantity').value;
                const priceEach = document.getElementById('sellPriceEach').value;

                try {
                    const response = await fetch('/admin/inventory-handler', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({
                            action: 'sell',
                            id: id,
                            quantity: quantity,
                            price_each: priceEach
                        })
                    });
                    
                    // Always try to parse JSON, even if response is not ok
                    let data;
                    try {
                        const text = await response.text();
                        data = JSON.parse(text);
                    } catch (e) {
                        // If parsing fails, try to refresh anyway (operation might have succeeded)
                        console.warn('Response parsing failed, refreshing items list anyway:', e);
                        window.closeSellModal();
                        await fetchItems();
                        showNotification('Sale may have been recorded. Refreshing list...', 'success');
                        return;
                    }
                    
                    if (data.success) {
                        showNotification('Sale recorded successfully', 'success');
                        window.closeSellModal();
                        // Always refresh items list to ensure consistency
                        await fetchItems();
                    } else {
                        showNotification(data.message || 'Failed to record sale', 'error');
                    }
                } catch (err) {
                    console.error('Sale error:', err);
                    // Always refresh to check actual state
                    window.closeSellModal();
                    await fetchItems();
                    showNotification('Refreshing list to verify sale...', 'success');
                }
            });
        });

        // Add Stock Modal
        let addStockModal = document.createElement('div');
        addStockModal.id = 'addStockModal';
        addStockModal.className = 'modal';
        addStockModal.innerHTML = `
            <div class="modal-content glass">
                <span class="close" onclick="window.closeAddStockModal()">&times;</span>
                <h2>Add Stock</h2>
                <form id="addStockForm">
                    <input type="hidden" id="addStockItemId">
                    <div class="form-group">
                        <label>Item</label>
                        <input type="text" id="addStockItemName" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label>Current Stock</label>
                        <input type="number" id="addStockCurrentStock" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                        <label>Pieces to Add</label>
                        <input type="number" id="addStockQuantity" class="form-control" min="1" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">Confirm Add</button>
                        <button type="button" class="btn btn-secondary" onclick="window.closeAddStockModal()">Cancel</button>
                    </div>
                </form>
            </div>`;
        document.body.appendChild(addStockModal);

        window.openAddStockModal = async function(id) {
            // Always fetch fresh data from server to ensure we have the latest item info
            try {
                const response = await fetch('/admin/inventory-handler', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=get_items`
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                if (data.success && data.items) {
                    currentItems = data.items;
                    const item = currentItems.find(i => String(i.id) === String(id) || Number(i.id) === Number(id));
                    
                    if (!item) {
                        showNotification('Item not found. Please refresh the page.', 'error');
                        return;
                    }
                    
                    document.getElementById('addStockItemId').value = item.id;
                    document.getElementById('addStockItemName').value = item.name;
                    document.getElementById('addStockCurrentStock').value = item.stock;
                    document.getElementById('addStockQuantity').value = '';
                    const addStockModalEl = document.getElementById('addStockModal');
                    if (addStockModalEl) addStockModalEl.style.display = 'block';
                } else {
                    showNotification('Error loading item data', 'error');
                }
            } catch (e) {
                console.error('Error fetching items:', e);
                showNotification('Error loading item data', 'error');
            }
        };

        window.closeAddStockModal = function() {
            const addStockModalEl = document.getElementById('addStockModal');
            if (addStockModalEl) addStockModalEl.style.display = 'none';
            const addStockForm = document.getElementById('addStockForm');
            if (addStockForm) addStockForm.reset();
        };

        document.addEventListener('DOMContentLoaded', () => {
            const addStockForm = document.getElementById('addStockForm');
            addStockForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('addStockItemId').value;
                const quantity = document.getElementById('addStockQuantity').value;

                try {
                    const response = await fetch('/admin/inventory-handler', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: new URLSearchParams({
                            action: 'add_stock',
                            id: id,
                            quantity: quantity
                        })
                    });
                    
                    // Always try to parse JSON, even if response is not ok
                    let data;
                    try {
                        const text = await response.text();
                        data = JSON.parse(text);
                    } catch (e) {
                        // If parsing fails, try to refresh anyway (operation might have succeeded)
                        console.warn('Response parsing failed, refreshing items list anyway:', e);
                        window.closeAddStockModal();
                        await fetchItems();
                        showNotification('Stock may have been added. Refreshing list...', 'success');
                        return;
                    }
                    
                    if (data.success) {
                        showNotification('Stock added successfully', 'success');
                        window.closeAddStockModal();
                        // Always refresh items list to ensure consistency
                        await fetchItems();
                    } else {
                        showNotification(data.message || 'Failed to add stock', 'error');
                    }
                } catch (err) {
                    console.error('Add stock error:', err);
                    // Always refresh to check actual state
                    window.closeAddStockModal();
                    await fetchItems();
                    showNotification('Refreshing list to verify stock addition...', 'success');
                }
            });
        });
    </script>
</body>
</html>
