<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductColor extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'size',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'color');
    }
}
