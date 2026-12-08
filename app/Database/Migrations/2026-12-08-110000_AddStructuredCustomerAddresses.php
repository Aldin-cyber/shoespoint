<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStructuredCustomerAddresses extends Migration
{
    private array $addressFields = [
        'province' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
            'null' => true,
        ],
        'city' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
            'null' => true,
        ],
        'district' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
            'null' => true,
        ],
        'village' => [
            'type' => 'VARCHAR',
            'constraint' => 100,
            'null' => true,
        ],
        'address_description' => [
            'type' => 'TEXT',
            'null' => true,
        ],
        'whatsapp' => [
            'type' => 'VARCHAR',
            'constraint' => 32,
            'null' => true,
        ],
        'map_url' => [
            'type' => 'TEXT',
            'null' => true,
        ],
    ];

    public function up()
    {
        $this->forge->addColumn('users', $this->addressFields);
        $this->forge->addColumn('orders', $this->addressFields);
    }

    public function down()
    {
        $fields = array_keys($this->addressFields);
        $this->forge->dropColumn('orders', $fields);
        $this->forge->dropColumn('users', $fields);
    }
}
