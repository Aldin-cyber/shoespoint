<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductSizeChoices extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('products', [
            'size' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addColumn('cart_items', [
            'size' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'color',
            ],
        ]);

        $this->forge->addColumn('order_items', [
            'size' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'color',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('cart_items', 'size');
        $this->forge->dropColumn('order_items', 'size');
        $this->forge->modifyColumn('products', [
            'size' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
        ]);
    }
}
