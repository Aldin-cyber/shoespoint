<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderPaymentProofs extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'payment_status' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'default' => 'not_required',
                'after' => 'payment_method',
            ],
            'payment_proof' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'payment_status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', ['payment_status', 'payment_proof']);
    }
}
