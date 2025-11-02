<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        // Always show the login page when accessing the root URL
        // Users can still access their dashboards via direct URL or after successful login
        return view('auth/login');
    }

    public function login()
    {
        // Check if this is a POST request or AJAX request
        $method = strtolower($this->request->getMethod());
        $isAjax = $this->request->hasHeader('X-Requested-With') || $this->request->isAJAX();
        $hasPostData = !empty($this->request->getPost());
        
        // If POST, AJAX, or has POST data, always return JSON
        if ($method === 'post' || $isAjax || $hasPostData) {
            try {
                $username = $this->request->getPost('username') ?? '';
                $password = $this->request->getPost('password') ?? '';
                $action = $this->request->getPost('action') ?? '';

                if ($action === 'login' && !empty($username) && !empty($password)) {
                    // First check if user exists (without status filter for debugging)
                    $userCheck = $this->userModel->where('username', $username)->first();
                    
                    if (!$userCheck) {
                        log_message('error', "Login failed: User '$username' not found");
                        return $this->response->setContentType('application/json')->setJSON([
                            'success' => false,
                            'message' => 'Invalid username or password',
                        ]);
                    }
                    
                    // Check status
                    if ($userCheck['status'] !== 'active') {
                        log_message('error', "Login failed: User '$username' status is '{$userCheck['status']}', not 'active'");
                        return $this->response->setContentType('application/json')->setJSON([
                            'success' => false,
                            'message' => 'Account is not active. Please contact administrator.',
                        ]);
                    }
                    
                    // Verify password
                    if (!password_verify($password, $userCheck['password'])) {
                        log_message('error', "Login failed: Password verification failed for user '$username'");
                        return $this->response->setContentType('application/json')->setJSON([
                            'success' => false,
                            'message' => 'Invalid username or password',
                        ]);
                    }
                    
                    // Login successful
                    $user = $userCheck;
                    
                    // Update last login
                    $this->userModel->updateLastLogin($user['id']);

                    // Set session
                    $this->session->set([
                        'user_id' => $user['id'],
                        'username' => $user['username'],
                        'role' => $user['role'],
                        'logged_in' => true,
                    ]);

                    // Use relative path for redirect - works on any computer/port
                    $redirectPath = $user['role'] === 'admin' ? '/admin/dashboard' : '/user/dashboard';

                    log_message('info', "Login successful for user: {$user['username']} (ID: {$user['id']})");
                    
                    return $this->response->setContentType('application/json')->setJSON([
                        'success' => true,
                        'message' => 'Login successful',
                        'redirect' => $redirectPath,
                        'user' => [
                            'id' => $user['id'],
                            'username' => $user['username'],
                            'role' => $user['role']
                        ]
                    ]);
                }

                // If action is not 'login', return error
                return $this->response->setContentType('application/json')->setJSON([
                    'success' => false,
                    'message' => 'Invalid request. Action: ' . ($action ?: 'missing'),
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Login error: ' . $e->getMessage());
                
                return $this->response->setContentType('application/json')->setJSON([
                    'success' => false,
                    'message' => 'An error occurred: ' . $e->getMessage(),
                ]);
            }
        }

        // Only return view for GET requests without POST data
        return view('auth/login');
    }

    public function register()
    {
        // Check if this is a POST request or AJAX request
        $method = strtolower($this->request->getMethod());
        $isAjax = $this->request->hasHeader('X-Requested-With') || $this->request->isAJAX();
        $hasPostData = !empty($this->request->getPost());
        
        // If POST, AJAX, or has POST data, always return JSON
        if ($method === 'post' || $isAjax || $hasPostData) {
            try {
                $username = $this->request->getPost('username') ?? '';
                $password = $this->request->getPost('password') ?? '';
                $email = $this->request->getPost('email') ?? '';
                $action = $this->request->getPost('action') ?? '';

                if ($action === 'register' && !empty($username) && !empty($password) && !empty($email)) {
                    // Check if username or email exists
                    $existingUser = $this->userModel->where('username', $username)
                        ->orWhere('email', $email)
                        ->first();

                    if ($existingUser) {
                        return $this->response->setContentType('application/json')->setJSON([
                            'success' => false,
                            'message' => 'Username or email already exists',
                        ]);
                    }

                    // Create user with restricted status
                    $data = [
                        'username' => $username,
                        'email' => $email,
                        'password' => $password,
                        'role' => 'user',
                        'status' => 'restricted',
                    ];

                    if ($this->userModel->insert($data)) {
                        return $this->response->setContentType('application/json')->setJSON([
                            'success' => true,
                            'message' => 'Account created. Please wait for the admin for approval.',
                        ]);
                    }

                    return $this->response->setContentType('application/json')->setJSON([
                        'success' => false,
                        'message' => 'Registration failed',
                    ]);
                }

                // If action is not 'register', return error
                return $this->response->setContentType('application/json')->setJSON([
                    'success' => false,
                    'message' => 'Invalid request. Action: ' . ($action ?: 'missing'),
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Registration error: ' . $e->getMessage());
                
                return $this->response->setContentType('application/json')->setJSON([
                    'success' => false,
                    'message' => 'An error occurred: ' . $e->getMessage(),
                ]);
            }
        }

        // Only return view for GET requests without POST data
        return view('auth/login');
    }

    public function logout()
    {
        $this->session->destroy();
        
        // Get configured baseURL from config file (should be http://localhost:8080/)
        $baseURL = config('App')->baseURL;
        $loginUrl = rtrim($baseURL, '/') . '/';
        
        // Return HTML page with JavaScript redirect - this WILL work regardless of subdirectory
        // JavaScript redirect ensures it goes to the exact URL we specify
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Logging out...</title>
    <script>
        // Force redirect to login page - JavaScript redirect always works
        window.location.replace("' . addslashes($loginUrl) . '");
    </script>
    <meta http-equiv="refresh" content="0;url=' . htmlspecialchars($loginUrl, ENT_QUOTES) . '">
</head>
<body>
    <p>Logging out... <a href="' . htmlspecialchars($loginUrl, ENT_QUOTES) . '">Click here if not redirected</a></p>
</body>
</html>';
        
        $response = service('response');
        $response->setBody($html);
        $response->setContentType('text/html');
        return $response;
    }

    public function heartbeat()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
            ]);
        }

        $userId = $this->session->get('user_id');
        $this->userModel->updateLastLogin($userId);

        return $this->response->setJSON([
            'success' => true,
        ]);
    }
}

