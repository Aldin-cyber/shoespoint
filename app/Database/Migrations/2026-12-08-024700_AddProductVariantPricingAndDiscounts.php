<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductVariantPricingAndDiscounts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'discount_percent' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'default' => 0,
                'after' => 'price',
            ],
        ]);

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'size' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('product_id');
        $this->forge->addKey(['product_id', 'size', 'color']);
        $this->forge->createTable('product_variant_prices', true);
    }

    public function down()
    {
        $this->forge->dropTable('product_variant_prices', true);
        $this->forge->dropColumn('products', 'discount_percent');
    }
}
