<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\InventoryModel;
use App\Models\ActivityModel;
use App\Models\SaleModel;
use App\Models\StockAdditionModel;
use App\Models\UserLogModel;

class Admin extends BaseController
{
    protected $userModel;
    protected $inventoryModel;
    protected $activityModel;
    protected $saleModel;
    protected $stockAdditionModel;
    protected $userLogModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->inventoryModel = new InventoryModel();
        $this->activityModel = new ActivityModel();
        $this->saleModel = new SaleModel();
        $this->stockAdditionModel = new StockAdditionModel();
        $this->userLogModel = new UserLogModel();
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        
        // Check admin role
        if ($this->session->get('role') !== 'admin') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
    }

    /**
     * Ensure cost_price column exists in inventory table
     * This method will add the column if it doesn't exist
     */
    protected function ensureCostPriceColumn()
    {
        try {
            // Check if column exists
            $fields = $this->db->getFieldData('inventory');
            $columnExists = false;
            foreach ($fields as $field) {
                if ($field->name === 'cost_price') {
                    $columnExists = true;
                    break;
                }
            }

            // Add column if it doesn't exist
            if (!$columnExists) {
                $forge = \Config\Database::forge();
                $fields = [
                    'cost_price' => [
                        'type'       => 'DECIMAL',
                        'constraint' => '10,2',
                        'null'       => true,
                        'after'      => 'price',
                    ],
                ];
                $forge->addColumn('inventory', $fields);
                log_message('info', 'cost_price column added to inventory table');
            }
        } catch (\Exception $e) {
            // Log error but don't throw - we'll handle missing column in insert
            log_message('error', 'Error ensuring cost_price column: ' . $e->getMessage());
        }
    }

    protected function getCurrentUser()
    {
        $userId = $this->session->get('user_id');
        
        // Use direct SQL query to ensure we get fresh data from database
        // This bypasses any caching or model issues
        $sql = "SELECT id, username, email, role, profile_image FROM users WHERE id = ?";
        $result = $this->db->query($sql, [$userId]);
        $user = $result->getRowArray();
        
        if (!$user) {
            log_message('error', 'getCurrentUser - User not found for ID: ' . $userId);
            return null;
        }
        
        log_message('debug', 'getCurrentUser - User ID: ' . $userId . ', Profile image: ' . ($user['profile_image'] ?? 'NULL'));
        
        return [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'] ?? null,
            'role' => $user['role'],
            'profile_image' => $user['profile_image'] ?? null,
        ];
    }

    public function dashboard($view = null)
    {
        $currentUser = $this->getCurrentUser();

        // Calculate statistics
        $totalUsers = $this->userModel->countAllResults();
        $totalProducts = $this->inventoryModel->countAllResults();

        // Low stock calculation
        $lowStockQuery = $this->db->query("SELECT MIN(stock) AS min_stock FROM inventory");
        $minRow = $lowStockQuery->getRowArray();
        $lowStockText = 'N/A';
        if ($minRow && $minRow['min_stock'] !== null) {
            $minStock = (int)$minRow['min_stock'];
            $itemsQuery = $this->db->query("SELECT name, stock FROM inventory WHERE stock = ? ORDER BY name ASC", [$minStock]);
            $items = $itemsQuery->getResultArray();
            if ($items) {
                $parts = [];
                foreach ($items as $it) {
                    $parts[] = $it['name'] . ' (' . (int)$it['stock'] . ')';
                }
                $lowStockText = implode(', ', $parts);
            }
        }

        // Today's activity
        $todayStart = date('Y-m-d 00:00:00');
        $todayEnd = date('Y-m-d 23:59:59');
        
        $soldQuery = $this->db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM sales WHERE DATE(sold_at) = CURDATE()");
        $soldResult = $soldQuery->getRowArray();
        $soldPieces = (int)($soldResult['total'] ?? 0);
        
        $addedQuery = $this->db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM stock_additions WHERE DATE(created_at) = CURDATE()");
        $addedResult = $addedQuery->getRowArray();
        $addedPieces = (int)($addedResult['total'] ?? 0);
        
        $todayActivityText = 'Sold: ' . $soldPieces . ' pcs, Added: ' . $addedPieces . ' pcs';

        // Recent activities
        $activities = $this->activityModel->getActivitiesWithUser(15);

        $data = [
            'currentUser' => $currentUser,
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'lowStockText' => $lowStockText,
            'todayActivityText' => $todayActivityText,
            'activities' => $activities,
            'view' => $view,
        ];

        return view('admin/dashboard', $data);
    }

    public function manageUsers()
    {
        // Redirect to dashboard with manage_users view parameter
        return redirect()->to(base_url('admin/dashboard?view=manage_users'));
    }

    public function inventory()
    {
        $currentUser = $this->getCurrentUser();
        return view('admin/inventory', ['currentUser' => $currentUser]);
    }

    public function reports()
    {
        $currentUser = $this->getCurrentUser();
        return view('admin/reports', ['currentUser' => $currentUser]);
    }

    public function settings()
    {
        // Get fresh user data from database to ensure profile_image is up to date
        $currentUser = $this->getCurrentUser();
        
        // Debug: Log current user data
        log_message('info', 'Settings page - Current user profile_image: ' . ($currentUser['profile_image'] ?? 'NULL'));
        
        return view('admin/settings', ['currentUser' => $currentUser]);
    }

    // API Endpoints

    public function getStatistics()
    {
        $totalUsers = $this->userModel->countAllResults();
        $totalProducts = $this->inventoryModel->countAllResults();

        // Low stock
        $lowStockQuery = $this->db->query("SELECT MIN(stock) AS min_stock FROM inventory");
        $minRow = $lowStockQuery->getRowArray();
        $lowStockText = 'N/A';
        if ($minRow && $minRow['min_stock'] !== null) {
            $minStock = (int)$minRow['min_stock'];
            $itemsQuery = $this->db->query("SELECT name, stock FROM inventory WHERE stock = ? ORDER BY name ASC", [$minStock]);
            $items = $itemsQuery->getResultArray();
            if ($items) {
                $parts = [];
                foreach ($items as $it) {
                    $parts[] = $it['name'] . ' (' . (int)$it['stock'] . ')';
                }
                $lowStockText = implode(', ', $parts);
            }
        }

        // Today's activity
        $soldQuery = $this->db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM sales WHERE DATE(sold_at) = CURDATE()");
        $soldResult = $soldQuery->getRowArray();
        $soldPieces = (int)($soldResult['total'] ?? 0);
        
        $addedQuery = $this->db->query("SELECT COALESCE(SUM(quantity), 0) as total FROM stock_additions WHERE DATE(created_at) = CURDATE()");
        $addedResult = $addedQuery->getRowArray();
        $addedPieces = (int)($addedResult['total'] ?? 0);
        
        $todayActivity = 'Sold: ' . $soldPieces . ' pcs, Added: ' . $addedPieces . ' items';

        return $this->response->setJSON([
            'totalUsers' => $totalUsers,
            'totalProducts' => $totalProducts,
            'lowStock' => $lowStockText,
            'todayActivity' => $todayActivity,
        ]);
    }

    public function getActivity()
    {
        $activities = $this->activityModel->getActivitiesWithUser(25);
        return $this->response->setJSON([
            'success' => true,
            'activities' => $activities,
        ]);
    }

    public function getUsers()
    {
        $search = $this->request->getGet('search') ?? '';
        $status = $this->request->getGet('status') ?? '';
        $role = $this->request->getGet('role') ?? '';

        $builder = $this->db->table('users');
        $builder->select('id, username, email, role, status, last_login, created_at');

        if ($search) {
            $builder->groupStart()
                ->like('username', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('status', $status);
        }

        if ($role) {
            $builder->where('role', $role);
        }

        $builder->orderBy('created_at', 'DESC');
        $users = $builder->get()->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'users' => $users,
        ]);
    }

    public function addUser()
    {
        $username = trim($this->request->getPost('username') ?? '');
        $email = trim($this->request->getPost('email') ?? '');
        $password = $this->request->getPost('password') ?? '';
        $role = $this->request->getPost('role') ?? 'user';
        $status = $this->request->getPost('status') ?? 'active';

        // Validation
        if (empty($username) || strlen($username) < 3 || strlen($username) > 50) {
            return $this->response->setJSON(['success' => false, 'message' => 'Username must be between 3 and 50 characters']);
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid email format']);
        }

        if (empty($password) || strlen($password) < 8) {
            return $this->response->setJSON(['success' => false, 'message' => 'Password must be at least 8 characters long']);
        }

        // Check if exists
        $existing = $this->userModel->where('username', $username)->orWhere('email', $email)->first();
        if ($existing) {
            return $this->response->setJSON(['success' => false, 'message' => 'Username or email already exists']);
        }

        // Create user
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'status' => $status,
        ];

        try {
            $userId = $this->userModel->insert($data);
            $this->db->table('user_logs')->insert([
                'user_id' => $userId,
                'action_type' => 'USER_CREATED',
                'details' => "User created by admin with role: $role",
                'ip_address' => $this->request->getIPAddress(),
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User created successfully',
                'user' => [
                    'id' => $userId,
                    'username' => $username,
                    'email' => $email,
                    'role' => $role,
                    'status' => $status,
                ],
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function manageUser()
    {
        $action = $this->request->getPost('action') ?? '';
        $userId = (int)($this->request->getPost('id') ?? 0);
        $currentUserId = $this->session->get('user_id');

        if ($userId == $currentUserId) {
            return $this->response->setJSON(['success' => false, 'message' => 'You cannot modify your own account']);
        }

        try {
            switch ($action) {
                case 'updateStatus':
                    $status = strtolower(trim($this->request->getPost('status') ?? ''));
                    if ($status === 'pending') $status = 'restricted';
                    if (!in_array($status, ['active', 'banned', 'restricted'])) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Invalid status']);
                    }

                    $this->userModel->update($userId, ['status' => $status]);
                    $this->db->table('user_logs')->insert([
                        'user_id' => $userId,
                        'action_type' => 'STATUS_CHANGE',
                        'details' => "Status changed to $status",
                        'ip_address' => $this->request->getIPAddress(),
                    ]);

                    return $this->response->setJSON(['success' => true, 'message' => "User status updated to $status successfully"]);

                case 'updateRole':
                    $newRole = strtolower(trim($this->request->getPost('role') ?? ''));
                    if (!in_array($newRole, ['admin', 'user'])) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Invalid role']);
                    }

                    $this->userModel->update($userId, ['role' => $newRole]);
                    $this->db->table('user_logs')->insert([
                        'user_id' => $userId,
                        'action_type' => 'ROLE_CHANGE',
                        'details' => "Role changed to $newRole by admin",
                        'ip_address' => $this->request->getIPAddress(),
                    ]);

                    return $this->response->setJSON(['success' => true, 'message' => "User role updated to $newRole successfully"]);

                case 'deleteUser':
                    // Delete related records
                    $this->db->table('inventory_logs')->where('user_id', $userId)->delete();
                    $this->db->table('inventory')->where('added_by', $userId)->delete();
                    $this->db->table('sales')->where('sold_by', $userId)->delete();
                    $this->db->table('stock_additions')->where('user_id', $userId)->delete();
                    
                    // Delete user
                    $this->userModel->delete($userId);
                    
                    // Log user deletion using query builder to handle NULL values correctly
                    $this->db->table('user_logs')->insert([
                        'user_id' => null,
                        'action_type' => 'USER_DELETED',
                        'details' => "User ID $userId deleted by admin",
                        'ip_address' => $this->request->getIPAddress(),
                    ]);

                    return $this->response->setJSON(['success' => true, 'message' => 'User deleted successfully']);

                default:
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid action']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function inventoryHandler()
    {
        $action = $this->request->getPost('action') ?? '';
        $currentUser = $this->getCurrentUser();

        switch ($action) {
            case 'get_items':
                $items = $this->inventoryModel->getInventoryWithUser();
                return $this->response->setJSON(['success' => true, 'items' => $items]);

            case 'get_categories':
                try {
                    $categories = $this->db->table('inventory')->select('category')->distinct()->orderBy('category', 'ASC')->get()->getResultArray();
                    $catList = array_values(array_filter(array_map(function($cat) {
                        return is_string($cat['category']) ? $cat['category'] : null;
                    }, $categories)));
                    sort($catList);
                    return $this->response->setJSON(['success' => true, 'categories' => $catList]);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Error fetching categories: ' . $e->getMessage()]);
                }

            case 'add':
                $name = $this->request->getPost('name') ?? '';
                $category = $this->request->getPost('category') ?? '';
                $stock = (int)($this->request->getPost('stock') ?? 0);
                $price = (float)($this->request->getPost('price') ?? 0); // Sell price
                $costPrice = (float)($this->request->getPost('cost_price') ?? 0); // Buy/Cost price
                // Description field removed - not used

                if (empty($name) || empty($category) || $stock < 0 || $price <= 0 || $costPrice < 0) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid input data']);
                }

                try {
                    // Ensure cost_price column exists before inserting
                    $this->ensureCostPriceColumn();
                    
                    $data = [
                        'name' => $name,
                        'category' => $category,
                        'stock' => $stock,
                        'price' => $price,
                        'cost_price' => $costPrice > 0 ? $costPrice : null,
                        'added_by' => $currentUser['id'],
                    ];

                    $itemId = $this->inventoryModel->insert($data);
                    $item = $this->inventoryModel->getItemWithUser($itemId);

                    // Log activity using query builder to handle null values correctly
                    $priceText = 'Sell: ₱' . number_format($price, 2);
                    if ($costPrice > 0) {
                        $priceText .= ', Cost: ₱' . number_format($costPrice, 2);
                    }
                    $details = $currentUser['username'] . ' added ' . $name . ' (' . $category . ') with stock ' . $stock . ' - ' . $priceText . '.';
                    $this->db->table('activities')->insert([
                        'item_id' => $itemId,
                        'user_id' => $currentUser['id'],
                        'action' => 'Add Item',
                        'details' => $details,
                    ]);

                    // Record stock addition using query builder for consistency
                    if ($stock > 0) {
                        $this->db->table('stock_additions')->insert([
                            'item_id' => $itemId,
                            'quantity' => $stock,
                            'user_id' => $currentUser['id'],
                        ]);
                    }

                    return $this->response->setJSON(['success' => true, 'message' => 'Item added successfully', 'item' => $item]);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Error adding item: ' . $e->getMessage()]);
                }

            case 'edit':
                $id = (int)($this->request->getPost('id') ?? 0);
                $name = $this->request->getPost('name') ?? '';
                $category = $this->request->getPost('category') ?? '';
                $stock = (int)($this->request->getPost('stock') ?? 0);
                $price = (float)($this->request->getPost('price') ?? 0); // Sell price
                $costPrice = (float)($this->request->getPost('cost_price') ?? 0); // Buy/Cost price
                // Description field removed - not editable

                if ($id <= 0 || empty($name) || empty($category) || $stock < 0 || $price <= 0 || $costPrice < 0) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid input data']);
                }

                try {
                    // Ensure cost_price column exists before updating
                    $this->ensureCostPriceColumn();
                    $old = $this->inventoryModel->find($id);
                    if (!$old) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Item not found']);
                    }

                    // Only admins can change stock directly
                    if ($currentUser['role'] !== 'admin') {
                        $stock = $old['stock'];
                    }

                    $data = [
                        'name' => $name,
                        'category' => $category,
                        'stock' => $stock,
                        'price' => $price,
                        'cost_price' => $costPrice > 0 ? $costPrice : null,
                        // Don't update description - keeping existing description
                    ];

                    $this->inventoryModel->update($id, $data);
                    $item = $this->inventoryModel->getItemWithUser($id);

                    // Log changes
                    $changes = [];
                    if ($old['name'] !== $name) $changes[] = 'edited ' . $old['name'] . ' to ' . $name;
                    if ($currentUser['role'] === 'admin' && $old['stock'] != $stock) $changes[] = 'updated pieces from ' . $old['stock'] . ' to ' . $stock;
                    if ($old['price'] != $price) $changes[] = 'updated sell price from ₱' . number_format($old['price'], 2) . ' to ₱' . number_format($price, 2);
                    $oldCostPrice = $old['cost_price'] ?? 0;
                    if ($oldCostPrice != $costPrice) $changes[] = 'updated cost price from ₱' . number_format($oldCostPrice, 2) . ' to ₱' . number_format($costPrice, 2);

                    if (!empty($changes)) {
                        $details = ucfirst($currentUser['username'] . ' ' . implode('; ', $changes) . '.');
                        // Use query builder to handle null values correctly
                        $this->db->table('activities')->insert([
                            'item_id' => $id,
                            'user_id' => $currentUser['id'],
                            'action' => 'Edit Item',
                            'details' => $details,
                        ]);
                    }

                    return $this->response->setJSON(['success' => true, 'message' => 'Item updated successfully', 'item' => $item]);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Error updating item: ' . $e->getMessage()]);
                }

            case 'delete':
                $id = (int)($this->request->getPost('id') ?? 0);
                if ($id <= 0) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid item ID']);
                }

                try {
                    $old = $this->inventoryModel->find($id);
                    if ($old) {
                        // Delete related records
                        $this->db->table('stock_additions')->where('item_id', $id)->delete();
                        $this->db->table('sales')->where('item_id', $id)->delete();
                        $this->db->table('inventory_logs')->where('product_id', $id)->delete();

                        // Delete item
                        $this->inventoryModel->delete($id);

                        // Log activity using query builder to handle null values correctly
                        $details = $currentUser['username'] . ' deleted ' . $old['name'] . ' (' . $old['category'] . ').';
                        $this->db->table('activities')->insert([
                            'item_id' => null,
                            'user_id' => $currentUser['id'],
                            'action' => 'Delete Item',
                            'details' => $details,
                        ]);
                    }

                    return $this->response->setJSON(['success' => true, 'message' => 'Item deleted successfully', 'id' => $id]);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Error deleting item: ' . $e->getMessage()]);
                }

            case 'sell':
                $id = (int)($this->request->getPost('id') ?? 0);
                $quantity = (int)($this->request->getPost('quantity') ?? 0);
                $priceEach = (float)($this->request->getPost('price_each') ?? 0);

                if ($id <= 0 || $quantity <= 0 || $priceEach < 0) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid input data']);
                }

                try {
                    $this->db->transStart();

                    $item = $this->inventoryModel->find($id);
                    if (!$item) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Item not found']);
                    }

                    if ($quantity > $item['stock']) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Insufficient stock']);
                    }

                    $newStock = $item['stock'] - $quantity;
                    $totalPrice = $quantity * $priceEach;

                    // Update stock using query builder for reliability
                    $stockUpdated = $this->db->table('inventory')->where('id', $id)->update(['stock' => $newStock]);
                    if (!$stockUpdated) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to update stock']);
                    }

                    // Insert sale using query builder for reliability
                    $saleInserted = $this->db->table('sales')->insert([
                        'item_id' => $id,
                        'quantity' => $quantity,
                        'price_each' => $priceEach,
                        'total_price' => $totalPrice,
                        'sold_by' => $currentUser['id'],
                        'sold_at' => date('Y-m-d H:i:s'),
                    ]);
                    if ($saleInserted === false) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to record sale']);
                    }

                    // Log activity using query builder to handle null values correctly
                    $details = $currentUser['username'] . ' sold ' . $quantity . ' pcs at ₱' . number_format($priceEach, 2) . ' (Total ₱' . number_format($totalPrice, 2) . ').';
                    $this->db->table('activities')->insert([
                        'item_id' => $id,
                        'user_id' => $currentUser['id'],
                        'action' => 'Sell Item',
                        'details' => $details,
                    ]);

                    $this->db->transComplete();

                    $item = $this->inventoryModel->getItemWithUser($id);
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Sale recorded successfully',
                        'item' => $item,
                        'sold' => ['quantity' => $quantity, 'price_each' => $priceEach, 'total_price' => $totalPrice],
                    ]);
                } catch (\Exception $e) {
                    $this->db->transRollback();
                    return $this->response->setJSON(['success' => false, 'message' => 'Error recording sale: ' . $e->getMessage()]);
                }

            case 'add_stock':
                $id = (int)($this->request->getPost('id') ?? 0);
                $quantity = (int)($this->request->getPost('quantity') ?? 0);

                if ($id <= 0 || $quantity <= 0) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid input data']);
                }

                try {
                    $this->db->transStart();

                    $item = $this->inventoryModel->find($id);
                    if (!$item) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Item not found']);
                    }

                    $newStock = $item['stock'] + $quantity;
                    // Update stock using query builder for reliability
                    $stockUpdated = $this->db->table('inventory')->where('id', $id)->update(['stock' => $newStock]);
                    if (!$stockUpdated) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to update stock']);
                    }

                    // Insert stock addition using query builder for reliability
                    $stockAddInserted = $this->db->table('stock_additions')->insert([
                        'item_id' => $id,
                        'quantity' => $quantity,
                        'user_id' => $currentUser['id'],
                    ]);
                    if ($stockAddInserted === false) {
                        $this->db->transRollback();
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to record stock addition']);
                    }

                    // Log activity using query builder to handle null values correctly
                    $details = $currentUser['username'] . ' added ' . $quantity . ' pieces to ' . $item['name'] . '.';
                    $this->db->table('activities')->insert([
                        'item_id' => $id,
                        'user_id' => $currentUser['id'],
                        'action' => 'Add Stock',
                        'details' => $details,
                    ]);

                    $this->db->transComplete();

                    $item = $this->inventoryModel->getItemWithUser($id);
                    return $this->response->setJSON(['success' => true, 'message' => 'Stock added successfully', 'item' => $item]);
                } catch (\Exception $e) {
                    $this->db->transRollback();
                    return $this->response->setJSON(['success' => false, 'message' => 'Error adding stock: ' . $e->getMessage()]);
                }

            case 'get_categories':
                try {
                    $categories = $this->inventoryModel->distinct()->select('category')->findAll();
                    $catList = array_values(array_filter(array_map(function($cat) {
                        return is_string($cat['category']) ? $cat['category'] : null;
                    }, $categories)));
                    sort($catList);
                    return $this->response->setJSON(['success' => true, 'categories' => $catList]);
                } catch (\Exception $e) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Error fetching categories: ' . $e->getMessage()]);
                }

            default:
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid action']);
        }
    }

    public function getReportStats()
    {
        $start = $this->request->getPost('start') ?? '';
        $end = $this->request->getPost('end') ?? '';
        
        if (!$start || !$end) {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing date range']);
        }

        try {
            // Ensure cost_price column exists before querying reports
            $this->ensureCostPriceColumn();
            $startDate = date('Y-m-d', strtotime($start)) . ' 00:00:00';
            $endDate = date('Y-m-d', strtotime($end . ' +1 day')) . ' 00:00:00';

            // Sales aggregates
            $salesQuery = $this->db->query("SELECT COALESCE(SUM(total_price),0) AS total_sales, COALESCE(SUM(quantity),0) AS total_items
                                           FROM sales WHERE sold_at >= ? AND sold_at < ?", [$startDate, $endDate]);
            $salesRow = $salesQuery->getRowArray() ?: ['total_sales' => 0, 'total_items' => 0];
            $totalSales = (float)$salesRow['total_sales'];
            $totalItemsSold = (int)$salesRow['total_items'];

            // Average daily sales
            $days = max(1, (int)ceil((strtotime($endDate) - strtotime($startDate)) / 86400));
            $avgDailySales = $days > 0 ? ($totalSales / $days) : 0.0;

            // Movement aggregates - Items In (stock additions)
            $itemsInQuery = $this->db->query("SELECT COALESCE(SUM(quantity),0) AS total FROM stock_additions WHERE created_at >= ? AND created_at < ?", [$startDate, $endDate]);
            $itemsInRow = $itemsInQuery->getRowArray() ?: ['total' => 0];
            $itemsIn = (int)($itemsInRow['total'] ?? 0);
            
            // Items Out (sales)
            $itemsOut = $totalItemsSold;
            
            // Net Movement (Items In - Items Out)
            $netMovement = $itemsIn - $itemsOut;

            // Profit analysis - calculate actual cost from inventory cost_price
            $totalRevenue = $totalSales;
            // Calculate total cost: sum of (quantity * cost_price) for all sales in date range
            $costQuery = $this->db->query(
                "SELECT COALESCE(SUM(s.quantity * COALESCE(i.cost_price, 0)), 0) AS total_cost
                 FROM sales s
                 LEFT JOIN inventory i ON i.id = s.item_id
                 WHERE s.sold_at >= ? AND s.sold_at < ?",
                [$startDate, $endDate]
            );
            $totalCost = (float)($costQuery->getRowArray()['total_cost'] ?? 0.0);
            $netProfit = $totalRevenue - $totalCost;

            // Best selling item
            $bestSellingQuery = $this->db->query(
                "SELECT i.name AS item_name, s.item_id, COALESCE(SUM(s.quantity),0) AS units
                 FROM sales s LEFT JOIN inventory i ON i.id = s.item_id
                 WHERE s.sold_at >= ? AND s.sold_at < ?
                 GROUP BY s.item_id, i.name
                 ORDER BY units DESC
                 LIMIT 1", [$startDate, $endDate]
            );
            $bestSelling = $bestSellingQuery->getRowArray() ?: ['item_name' => 'N/A', 'units' => 0];

            // Highest revenue item
            $highestRevenueQuery = $this->db->query(
                "SELECT i.name AS item_name, s.item_id, COALESCE(SUM(s.total_price),0) AS revenue
                 FROM sales s LEFT JOIN inventory i ON i.id = s.item_id
                 WHERE s.sold_at >= ? AND s.sold_at < ?
                 GROUP BY s.item_id, i.name
                 ORDER BY revenue DESC
                 LIMIT 1", [$startDate, $endDate]
            );
            $highestRevenue = $highestRevenueQuery->getRowArray() ?: ['item_name' => 'N/A', 'revenue' => 0.0];

            // Highest profit item - calculate actual profit (revenue - cost)
            $highestProfitQuery = $this->db->query(
                "SELECT i.name AS item_name, s.item_id, 
                        COALESCE(SUM(s.total_price),0) AS revenue,
                        COALESCE(SUM(s.quantity * COALESCE(i.cost_price, 0)), 0) AS cost,
                        COALESCE(SUM(s.total_price),0) - COALESCE(SUM(s.quantity * COALESCE(i.cost_price, 0)), 0) AS profit
                 FROM sales s LEFT JOIN inventory i ON i.id = s.item_id
                 WHERE s.sold_at >= ? AND s.sold_at < ?
                 GROUP BY s.item_id, i.name
                 ORDER BY profit DESC
                 LIMIT 1", [$startDate, $endDate]
            );
            $highestProfitRow = $highestProfitQuery->getRowArray() ?: ['item_name' => 'N/A', 'profit' => 0.0];
            $highestProfit = ['item_name' => $highestProfitRow['item_name'], 'profit' => (float)($highestProfitRow['profit'] ?? 0.0)];

            return $this->response->setJSON([
                'success' => true,
                'sales' => [
                    'totalSales' => $totalSales,
                    'avgDailySales' => $avgDailySales,
                    'totalItemsSold' => $totalItemsSold,
                ],
                'movement' => [
                    'itemsIn' => $itemsIn,
                    'itemsOut' => $itemsOut,
                    'netMovement' => $netMovement,
                ],
                'profit' => [
                    'totalRevenue' => $totalRevenue,
                    'totalCost' => $totalCost,
                    'netProfit' => $netProfit,
                ],
                'stats' => [
                    'bestSelling' => ['name' => (string)$bestSelling['item_name'], 'units' => (int)$bestSelling['units']],
                    'highestRevenue' => ['name' => (string)$highestRevenue['item_name'], 'revenue' => (float)$highestRevenue['revenue']],
                    'highestProfit' => ['name' => (string)$highestProfit['item_name'], 'profit' => (float)$highestProfit['profit']],
                ],
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function settingsHandler()
    {
        $updateType = $this->request->getPost('updateType') ?? '';
        $currentPassword = $this->request->getPost('currentPassword') ?? '';
        $currentUser = $this->getCurrentUser();

        if (empty($currentPassword)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Current password is required']);
        }

        // Verify password
        $user = $this->userModel->find($currentUser['id']);
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found']);
        }
        
        if (!password_verify($currentPassword, $user['password'])) {
            log_message('error', "Password verification failed for user ID: {$currentUser['id']}");
            return $this->response->setJSON(['success' => false, 'message' => 'Current password is incorrect']);
        }

        try {
            switch ($updateType) {
                case 'username':
                    $newUsername = trim($this->request->getPost('username') ?? '');
                    if ($newUsername === '') {
                        return $this->response->setJSON(['success' => false, 'message' => 'Username cannot be empty']);
                    }
                    // Check if username exists
                    $existing = $this->userModel->where('username', $newUsername)->where('id !=', $currentUser['id'])->first();
                    if ($existing) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Username already exists']);
                    }
                    $this->userModel->update($currentUser['id'], ['username' => $newUsername]);
                    $this->session->set('username', $newUsername);
                    return $this->response->setJSON(['success' => true, 'message' => 'Username updated successfully', 'username' => $newUsername]);

                case 'email':
                    $newEmail = trim($this->request->getPost('email') ?? '');
                    if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Invalid email address format']);
                    }
                    // Check if email exists
                    $existing = $this->userModel->where('email', $newEmail)->where('id !=', $currentUser['id'])->first();
                    if ($existing) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Email already exists']);
                    }
                    $this->userModel->update($currentUser['id'], ['email' => $newEmail]);
                    return $this->response->setJSON(['success' => true, 'message' => 'Email updated successfully', 'email' => $newEmail]);

                case 'password':
                    $newPassword = $this->request->getPost('newPassword') ?? '';
                    $confirmPassword = $this->request->getPost('confirmPassword') ?? '';
                    if ($newPassword === '' || strlen($newPassword) < 6) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Password must be at least 6 characters']);
                    }
                    if ($newPassword !== $confirmPassword) {
                        return $this->response->setJSON(['success' => false, 'message' => 'New passwords do not match']);
                    }
                    
                    // Hash the new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    
                    // Verify hash was generated correctly BEFORE saving
                    if (!password_verify($newPassword, $hashedPassword)) {
                        log_message('error', "Password hash verification failed during generation");
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to generate password hash']);
                    }
                    
                    // Use raw SQL to ensure password is saved correctly (bypasses any model/query builder issues)
                    $sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
                    $updateStmt = $this->db->query($sql, [$hashedPassword, $currentUser['id']]);
                    
                    if ($updateStmt === false) {
                        log_message('error', "Password update SQL failed for user ID: {$currentUser['id']}");
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to update password in database']);
                    }
                    
                    // CRITICAL: Immediately verify the password was saved correctly
                    $verifySql = "SELECT password FROM users WHERE id = ?";
                    $verifyStmt = $this->db->query($verifySql, [$currentUser['id']]);
                    $updatedUser = $verifyStmt->getRowArray();
                    
                    if (!$updatedUser) {
                        log_message('error', "Could not retrieve updated password for user ID: {$currentUser['id']}");
                        return $this->response->setJSON(['success' => false, 'message' => 'Password update may have failed - user not found']);
                    }
                    
                    // Verify the new password works with what was saved
                    if (!password_verify($newPassword, $updatedUser['password'])) {
                        // Log detailed info for debugging
                        log_message('error', "Password verification failed after update. User ID: {$currentUser['id']}, Hash length: " . strlen($updatedUser['password']));
                        log_message('error', "Stored hash preview: " . substr($updatedUser['password'], 0, 30));
                        log_message('error', "Generated hash preview: " . substr($hashedPassword, 0, 30));
                        
                        return $this->response->setJSON([
                            'success' => false, 
                            'message' => 'Password was saved but verification failed. The new password may not work for login. Please use reset_admin.php to reset.'
                        ]);
                    }
                    
                    // Double-check: Test with the exact same verification method login uses
                    $loginTestSql = "SELECT id, username, password, role, status FROM users WHERE username = ? AND status = 'active'";
                    $loginTestStmt = $this->db->query($loginTestSql, [$currentUser['username']]);
                    $loginTestUser = $loginTestStmt->getRowArray();
                    
                    if ($loginTestUser && password_verify($newPassword, $loginTestUser['password'])) {
                        log_message('info', "Password successfully updated and verified for login. User ID: {$currentUser['id']}, Username: {$currentUser['username']}");
                        return $this->response->setJSON([
                            'success' => true, 
                            'message' => 'Password updated successfully! You can now logout and login with your new password.',
                            'test_info' => 'Password verified - ready for login'
                        ]);
                    } else {
                        log_message('error', "Login simulation failed after password update");
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Password update completed but login test failed. Please contact administrator.'
                        ]);
                    }

                case 'image':
                    // Ensure profile_image column exists in database
                    try {
                        $this->db->query("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL");
                        log_message('info', 'profile_image column added to users table');
                    } catch (\Exception $e) {
                        // Column already exists, ignore
                        log_message('debug', 'profile_image column check: ' . $e->getMessage());
                    }
                    
                    $file = $this->request->getFile('profileImage');
                    if (!$file || !$file->isValid() || $file->hasMoved()) {
                        log_message('error', 'Profile image upload failed: Invalid file or file already moved');
                        return $this->response->setJSON(['success' => false, 'message' => 'No image file provided. Please select a PNG, JPG, or GIF image.']);
                    }

                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                    $extension = strtolower($file->getExtension());
                    if (!in_array($extension, $allowedExtensions)) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Invalid file extension. Only JPG, PNG, and GIF are allowed.']);
                    }

                    // Get current user data to check for old image - use direct query to ensure we get fresh data
                    $userCheckSql = "SELECT profile_image FROM users WHERE id = ?";
                    $userCheckResult = $this->db->query($userCheckSql, [$currentUser['id']]);
                    $userCheckRow = $userCheckResult->getRowArray();
                    $oldImageName = $userCheckRow['profile_image'] ?? null;

                    // Set upload directory - ensure it's an absolute path
                    $uploadDir = FCPATH . 'images1/profile/';
                    if (!is_dir($uploadDir)) {
                        if (!mkdir($uploadDir, 0777, true)) {
                            log_message('error', 'Failed to create upload directory: ' . $uploadDir);
                            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create upload directory']);
                        }
                    }

                    // Check if directory is writable
                    if (!is_writable($uploadDir)) {
                        log_message('error', 'Upload directory is not writable: ' . $uploadDir);
                        return $this->response->setJSON(['success' => false, 'message' => 'Upload directory is not writable']);
                    }

                    // Generate unique filename
                    $fileName = 'profile_' . $currentUser['id'] . '_' . time() . '.' . $extension;
                    $targetPath = $uploadDir . $fileName;

                    // Move uploaded file
                    if ($file->move($uploadDir, $fileName)) {
                        // Verify file was saved
                        if (!file_exists($targetPath)) {
                            log_message('error', 'File was moved but does not exist: ' . $targetPath);
                            return $this->response->setJSON(['success' => false, 'message' => 'File was uploaded but could not be verified']);
                        }

                        // Ensure profile_image column exists
                        try {
                            $checkColSql = "SHOW COLUMNS FROM users LIKE 'profile_image'";
                            $colCheck = $this->db->query($checkColSql);
                            if ($colCheck->getNumRows() == 0) {
                                $this->db->query("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL");
                                log_message('info', 'Added profile_image column to users table');
                            }
                        } catch (\Exception $e) {
                            log_message('warning', 'Column check failed: ' . $e->getMessage());
                            // Try to add column anyway
                            try {
                                $this->db->query("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL");
                            } catch (\Exception $e2) {
                                // Column probably exists, continue
                            }
                        }
                        
                        // CRITICAL: Use RAW SQL UPDATE to bypass ALL model validation, callbacks, and protected fields
                        // This ensures the profile_image is saved directly to the database without any interference
                        $updateSql = "UPDATE users SET profile_image = ?, updated_at = NOW() WHERE id = ?";
                        $updateParams = [$fileName, $currentUser['id']];
                        $result = $this->db->query($updateSql, $updateParams);
                        
                        // Get affected rows
                        $rowsAffected = $this->db->affectedRows();
                        log_message('info', 'RAW SQL UPDATE executed - Rows affected: ' . $rowsAffected . ' for user ID: ' . $currentUser['id'] . ', Filename: ' . $fileName);
                        
                        // CRITICAL: Immediately verify database was updated correctly
                        $checkSql = "SELECT profile_image, updated_at FROM users WHERE id = ?";
                        $checkResult = $this->db->query($checkSql, [$currentUser['id']]);
                        $checkRow = $checkResult->getRowArray();
                        
                        log_message('info', 'Database verification - User ID: ' . $currentUser['id'] . ', Stored filename: ' . ($checkRow['profile_image'] ?? 'NULL') . ', Updated at: ' . ($checkRow['updated_at'] ?? 'NULL'));
                        
                        // If verification shows the update didn't work, try again with explicit transaction
                        if (!$checkRow || $checkRow['profile_image'] !== $fileName) {
                            log_message('error', 'First update attempt failed - Retrying with transaction');
                            $this->db->transStart();
                            $retrySql = "UPDATE users SET profile_image = ?, updated_at = NOW() WHERE id = ?";
                            $this->db->query($retrySql, [$fileName, $currentUser['id']]);
                            $this->db->transComplete();
                            
                            // Verify again
                            $checkResult2 = $this->db->query($checkSql, [$currentUser['id']]);
                            $checkRow2 = $checkResult2->getRowArray();
                            
                            if ($checkRow2 && $checkRow2['profile_image'] === $fileName) {
                                log_message('info', 'Retry successful - profile_image now saved correctly');
                                $checkRow = $checkRow2;
                            } else {
                                log_message('error', 'CRITICAL: Even retry failed - profile_image not saved. DB value: ' . ($checkRow2['profile_image'] ?? 'NULL'));
                            }
                        }
                        
                        if ($checkRow && $checkRow['profile_image'] === $fileName) {
                                // Delete old profile image if it exists and is different
                                if ($oldImageName && $oldImageName !== $fileName && file_exists($uploadDir . $oldImageName)) {
                                    @unlink($uploadDir . $oldImageName);
                                }
                                
                                log_message('info', 'Profile image updated successfully for user ID: ' . $currentUser['id'] . ' File: ' . $fileName . ' Path: ' . $targetPath);
                                
                                // Verify file exists on disk
                                if (!file_exists($targetPath)) {
                                    log_message('error', 'File does not exist after upload: ' . $targetPath);
                                    return $this->response->setJSON(['success' => false, 'message' => 'Image file was not saved correctly']);
                                }
                                
                                // Verify file size is greater than 0
                                if (filesize($targetPath) == 0) {
                                    log_message('error', 'Uploaded file is empty: ' . $targetPath);
                                    unlink($targetPath);
                                    return $this->response->setJSON(['success' => false, 'message' => 'Uploaded image file is empty']);
                                }
                                
                                // Return full URL for the image - use config baseURL directly
                                $config = config('App');
                                $baseUrl = rtrim($config->baseURL, '/');
                                $imageUrl = $baseUrl . '/images1/profile/' . $fileName;
                                
                                log_message('info', 'Image URL generated: ' . $imageUrl . ', File size: ' . filesize($targetPath) . ' bytes');
                                
                                return $this->response->setJSON([
                                    'success' => true, 
                                    'message' => 'Profile image updated successfully', 
                                    'profile_image' => $fileName,
                                    'image_url' => $imageUrl,
                                    'file_exists' => file_exists($targetPath),
                                    'file_size' => filesize($targetPath),
                                    'debug' => [
                                        'filename' => $fileName,
                                        'file_path' => $targetPath,
                                        'url' => $imageUrl,
                                        'base_url' => $baseUrl
                                    ]
                                ]);
                            } else {
                                log_message('error', 'Database update verification failed for user ID: ' . $currentUser['id'] . ' Expected: ' . $fileName . ' Got: ' . ($checkRow['profile_image'] ?? 'NULL'));
                                // Remove uploaded file if database update failed
                                if (file_exists($targetPath)) {
                                    unlink($targetPath);
                                }
                                return $this->response->setJSON(['success' => false, 'message' => 'Database update could not be verified']);
                            }
                    } else {
                        $errors = $file->getErrorString();
                        log_message('error', 'Failed to move uploaded file: ' . $errors);
                        return $this->response->setJSON(['success' => false, 'message' => 'Failed to save uploaded image: ' . $errors]);
                    }

                default:
                    return $this->response->setJSON(['success' => false, 'message' => 'Invalid update type: ' . $updateType]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function resetActivity()
    {
        $password = $this->request->getPost('password') ?? '';
        $type = $this->request->getPost('type') ?? '';
        
        if (!$password || !in_array($type, ['today', 'recent'], true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $currentUser = $this->getCurrentUser();
        
        // Verify password
        $user = $this->userModel->find($currentUser['id']);
        if (!password_verify($password, $user['password'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid password']);
        }

        try {
            if ($type === 'today') {
                $this->db->transStart();
                $this->db->query("DELETE FROM sales WHERE DATE(sold_at) = CURDATE()");
                $this->db->query("DELETE FROM stock_additions WHERE DATE(created_at) = CURDATE()");
                $this->db->transComplete();
                return $this->response->setJSON(['success' => true, 'message' => "Today's activity reset"]);
            }

            if ($type === 'recent') {
                $this->db->table('activities')->truncate();
                return $this->response->setJSON(['success' => true, 'message' => 'Recent activity cleared']);
            }
        } catch (\Exception $e) {
            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
            }
            return $this->response->setJSON(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function resetReports()
    {
        $password = $this->request->getPost('password') ?? '';
        $start = $this->request->getPost('start') ?? '';
        $end = $this->request->getPost('end') ?? '';
        
        if (!$password || !$start || !$end) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $currentUser = $this->getCurrentUser();
        
        // Verify password
        $user = $this->userModel->find($currentUser['id']);
        if (!password_verify($password, $user['password'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid password']);
        }

        try {
            $startDate = date('Y-m-d', strtotime($start)) . ' 00:00:00';
            $endDate = date('Y-m-d', strtotime($end . ' +1 day')) . ' 00:00:00';

            $this->db->transStart();
            
            // Delete sales in date range
            $this->db->query("DELETE FROM sales WHERE sold_at >= ? AND sold_at < ?", [$startDate, $endDate]);
            
            // Delete stock additions in date range
            $this->db->query("DELETE FROM stock_additions WHERE created_at >= ? AND created_at < ?", [$startDate, $endDate]);
            
            $this->db->transComplete();

            // Verify transaction succeeded
            if ($this->db->transStatus() === false) {
                return $this->response->setJSON(['success' => false, 'message' => 'Transaction failed']);
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Reports data reset successfully']);
        } catch (\Exception $e) {
            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
            }
            return $this->response->setJSON(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function getLastLogins()
    {
        try {
            $users = $this->userModel->select('id, last_login')->findAll();
            $lastLogins = [];
            foreach ($users as $user) {
                $lastLogins[$user['id']] = $user['last_login'];
            }
            return $this->response->setJSON([
                'success' => true,
                'last_logins' => $lastLogins
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching last login times: ' . $e->getMessage()
            ]);
        }
    }

    public function getUserLogs()
    {
        $userId = $this->request->getGet('user_id') ?? 0;
        
        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'User ID is required'
            ]);
        }

        try {
            $logs = $this->userLogModel->where('user_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->limit(50)
                ->findAll();

            // Format dates
            foreach ($logs as &$log) {
                if ($log['created_at']) {
                    $log['created_at'] = date('M j, Y g:i A', strtotime($log['created_at']));
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'logs' => $logs
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    public function deleteUsers()
    {
        try {
            // Delete all users with 'user' role (keep admins)
            $this->db->table('users')->where('role', 'user')->delete();
            
            $deletedCount = $this->db->affectedRows();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => "All user accounts ({$deletedCount}) have been deleted successfully"
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'error' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }
}

