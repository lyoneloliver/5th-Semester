<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFeaturedProducts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'is_featured' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'unsigned' => true,
                'default' => 0,
                'after' => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'is_featured');
    }
}
