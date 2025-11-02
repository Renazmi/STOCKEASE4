<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;

class CreateUser extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'User Management';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'user:create';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Creates a new user account. Migrated from StockEase/create_user.php';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'user:create [username] [password] [email] [options]';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [
        'username' => 'Username for the new user',
        'password' => 'Password for the new user',
        'email' => 'Email address for the new user',
    ];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [
        '--role' => 'User role (admin or user). Default: user',
        '--status' => 'User status (active, banned, restricted). Default: active',
    ];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $userModel = new UserModel();

        // Get username
        $username = $params[0] ?? CLI::prompt('Username', null, 'required');
        if (empty($username)) {
            CLI::error('Username is required');
            return;
        }

        // Get password
        $password = $params[1] ?? CLI::prompt('Password', null, 'required');
        if (empty($password)) {
            CLI::error('Password is required');
            return;
        }

        // Get email
        $email = $params[2] ?? CLI::prompt('Email', null, 'required');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            CLI::error('Valid email is required');
            return;
        }

        // Get role (optional)
        $role = CLI::getOption('role') ?? CLI::prompt('Role (admin/user)', 'user');
        if (!in_array($role, ['admin', 'user'])) {
            CLI::error('Role must be either "admin" or "user"');
            return;
        }

        // Get status (optional)
        $status = CLI::getOption('status') ?? CLI::prompt('Status (active/banned/restricted)', 'active');
        if (!in_array($status, ['active', 'banned', 'restricted'])) {
            CLI::error('Status must be "active", "banned", or "restricted"');
            return;
        }

        // Check if user exists
        $existingUser = $userModel->where('username', $username)
            ->orWhere('email', $email)
            ->first();

        if ($existingUser) {
            CLI::error('Username or email already exists');
            return;
        }

        // Create user
        try {
            $data = [
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'status' => $status,
            ];

            $userId = $userModel->insert($data);

            if ($userId) {
                CLI::write('User created successfully!', 'green');
                CLI::write("ID: {$userId}", 'green');
                CLI::write("Username: {$username}", 'green');
                CLI::write("Email: {$email}", 'green');
                CLI::write("Role: {$role}", 'green');
                CLI::write("Status: {$status}", 'green');
                CLI::newLine();
                CLI::write('You can now login at: ' . base_url('auth'), 'yellow');
            } else {
                CLI::error('Failed to create user');
            }
        } catch (\Exception $e) {
            CLI::error('Error creating user: ' . $e->getMessage());
        }
    }
}

