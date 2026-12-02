<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStoreSettings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'TINYINT',
                'unsigned' => true,
            ],
            'shipping_fee' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
                'default' => '0.00',
            ],
            'free_shipping_threshold' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
                'default' => '0.00',
            ],
            'bank_accounts' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'payment_instructions' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'store_contact' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('store_settings');

        $this->db->table('store_settings')->insert([
            'id' => 1,
            'shipping_fee' => '0.00',
            'free_shipping_threshold' => '0.00',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('store_settings', true);
    }
}
