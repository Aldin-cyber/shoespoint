<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentMethodsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'code' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
            ],
            'label' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'type' => [
                'type' => 'VARCHAR',
                'constraint' => 16,
            ],
            'account_number' => [
                'type' => 'VARCHAR',
                'constraint' => 64,
                'default' => '',
            ],
            'account_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'default' => '',
            ],
            'enabled' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 10,
                'default' => 0,
            ],
        ]);
        $this->forge->addPrimaryKey('code');
        $this->forge->createTable('payment_methods');

        $methods = config('Payment')->methods;
        $rows = [];
        foreach ($methods as $code => $method) {
            $rows[] = [
                'code' => $code,
                'label' => $method['label'],
                'type' => $method['type'],
                'account_number' => $method['account_number'],
                'account_name' => $method['account_name'],
                'enabled' => $method['type'] === 'cod' || $method['account_number'] !== '' ? 1 : 0,
                'sort_order' => count($rows),
            ];
        }

        if ($rows !== []) {
            $this->db->table('payment_methods')->insertBatch($rows);
        }
    }

    public function down()
    {
        $this->forge->dropTable('payment_methods', true);
    }
}
