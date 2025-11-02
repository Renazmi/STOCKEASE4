<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'email',
        'password',
        'role',
        'status',
        'login_attempts',
        'last_login',
        'profile_image',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,{id}]',
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'permit_empty|min_length[8]',
        'role'     => 'in_list[admin,user]',
        'status'   => 'in_list[active,banned,restricted]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function verifyPassword(string $username, string $password): bool
    {
        $user = $this->where('username', $username)->first();
        if (!$user) {
            return false;
        }
        return password_verify($password, $user['password']);
    }

    public function updateLastLogin(int $userId)
    {
        try {
            // Use database builder directly with MySQL NOW() for accurate server-side timestamp
            // This bypasses model validation and uses database server time directly
            $db = db_connect();
            $builder = $db->table($this->table);
            
            // Use set() with NOW() as a raw expression (third parameter false = raw SQL)
            // This ensures we get the exact database server timestamp, not PHP's time
            $builder->set('last_login', 'NOW()', false);
            $builder->where('id', $userId);
            
            $result = $builder->update();
            
            // Verify the update by fetching the updated value
            if ($result) {
                $verifyBuilder = $db->table($this->table);
                $updatedUser = $verifyBuilder->select('last_login')->where('id', $userId)->get()->getRowArray();
                log_message('info', "Successfully updated last_login for user ID: {$userId} to: " . ($updatedUser['last_login'] ?? 'N/A'));
            } else {
                $error = $db->error();
                log_message('error', "Failed to update last_login for user ID: {$userId}. Error: " . json_encode($error));
            }
            
            return $result !== false;
        } catch (\Exception $e) {
            log_message('error', "Exception updating last_login for user ID: {$userId}. Error: " . $e->getMessage());
            return false;
        }
    }
}

