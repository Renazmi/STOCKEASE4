<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryModel extends Model
{
    protected $table            = 'inventory';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'category',
        'stock',
        'price',
        'cost_price',
        'description',
        'added_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getInventoryWithUser()
    {
        return $this->select('inventory.*, users.username as added_by_name')
            ->join('users', 'users.id = inventory.added_by', 'left')
            ->orderBy('inventory.created_at', 'DESC')
            ->findAll();
    }

    public function getItemWithUser(int $id)
    {
        return $this->select('inventory.*, users.username as added_by_name')
            ->join('users', 'users.id = inventory.added_by', 'left')
            ->where('inventory.id', $id)
            ->first();
    }
}

