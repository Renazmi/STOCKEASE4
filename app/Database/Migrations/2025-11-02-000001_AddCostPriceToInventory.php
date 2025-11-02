<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCostPriceToInventory extends Migration
{
    public function up()
    {
        // Add cost_price column to inventory table
        $fields = [
            'cost_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
                'after'      => 'price',
            ],
        ];
        $this->forge->addColumn('inventory', $fields);
    }

    public function down()
    {
        // Remove cost_price column
        $this->forge->dropColumn('inventory', 'cost_price');
    }
}

