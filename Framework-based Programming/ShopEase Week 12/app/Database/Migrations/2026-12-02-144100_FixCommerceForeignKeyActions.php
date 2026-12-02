<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixCommerceForeignKeyActions extends Migration
{
    public function up()
    {
        $this->replaceForeignKey(
            'cart_items',
            'product_id',
            'products',
            'id',
            'CASCADE',
            'RESTRICT'
        );
        $this->replaceForeignKey(
            'orders',
            'user_id',
            'users',
            'id',
            'CASCADE',
            'RESTRICT'
        );
        $this->replaceForeignKey(
            'orders',
            'payment_verified_by',
            'users',
            'id',
            'CASCADE',
            'SET NULL'
        );
        $this->replaceForeignKey(
            'order_items',
            'product_id',
            'products',
            'id',
            'CASCADE',
            'SET NULL'
        );
        $this->replaceForeignKey(
            'order_status_history',
            'actor_id',
            'users',
            'id',
            'CASCADE',
            'SET NULL'
        );
        $this->forge->addForeignKey(
            'payment_reviewed_by',
            'users',
            'id',
            'CASCADE',
            'SET NULL',
            'orders_payment_reviewed_by_foreign'
        );
        $this->forge->processIndexes('orders');
    }

    public function down()
    {
        $this->replaceForeignKey(
            'cart_items',
            'product_id',
            'products',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->replaceForeignKey(
            'orders',
            'user_id',
            'users',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->replaceForeignKey(
            'orders',
            'payment_verified_by',
            'users',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->replaceForeignKey(
            'order_items',
            'product_id',
            'products',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->replaceForeignKey(
            'order_status_history',
            'actor_id',
            'users',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->forge->dropForeignKey('orders', 'orders_payment_reviewed_by_foreign');
        $this->forge->addForeignKey(
            'payment_reviewed_by',
            'users',
            'id',
            'SET NULL',
            'CASCADE',
            'orders_payment_reviewed_by_foreign'
        );
        $this->forge->processIndexes('orders');
    }

    private function replaceForeignKey(
        string $table,
        string $field,
        string $referenceTable,
        string $referenceField,
        string $onUpdate,
        string $onDelete
    ): void {
        $name = $table . '_' . $field . '_foreign';
        $this->forge->dropForeignKey($table, $name);
        $this->forge->addForeignKey(
            $field,
            $referenceTable,
            $referenceField,
            $onUpdate,
            $onDelete,
            $name
        );
        $this->forge->processIndexes($table);
    }
}
