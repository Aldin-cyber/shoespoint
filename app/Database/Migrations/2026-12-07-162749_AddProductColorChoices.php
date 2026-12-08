<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductColorChoices extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('products', [
            'color' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addColumn('cart_items', [
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'product_id',
            ],
        ]);

        $this->forge->addColumn('order_items', [
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'product_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('cart_items', 'color');
        $this->forge->dropColumn('order_items', 'color');
        $this->forge->modifyColumn('products', [
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
        ]);
    }
}
