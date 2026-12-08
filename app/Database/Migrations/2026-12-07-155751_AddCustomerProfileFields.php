<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCustomerProfileFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'address' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'email',
            ],
            'profile_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'address',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['address', 'profile_image']);
    }
}
