<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderPaymentDetails extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orders', [
            'bank_accounts_snapshot' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'customer_note',
            ],
            'payment_instructions_snapshot' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'bank_accounts_snapshot',
            ],
            'payment_reviewed_by' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true,
                'after' => 'payment_verified_by',
            ],
            'payment_reviewed_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'payment_reviewed_by',
            ],
            'payment_review_note' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'payment_reviewed_at',
            ],
        ]);
        $this->forge->addForeignKey(
            'payment_reviewed_by',
            'users',
            'id',
            'SET NULL',
            'CASCADE',
            'orders'
        );
    }

    public function down()
    {
        $this->forge->dropForeignKey('orders', 'orders_payment_reviewed_by_foreign');
        $this->forge->dropColumn('orders', [
            'bank_accounts_snapshot',
            'payment_instructions_snapshot',
            'payment_reviewed_by',
            'payment_reviewed_at',
            'payment_review_note',
        ]);
    }
}
