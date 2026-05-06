<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDropsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'unique'     => true,
            ],
            'brand' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'release_date' => [
                'type' => 'DATETIME',
            ],
            'retail_price_kes' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'resell_estimate_kes' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'hype_level' => [
                'type'       => 'ENUM',
                'constraint' => ['cool', 'hot', 'electric', 'grail'],
                'default'    => 'hot',
            ],
            'raffle_eligible' => [
                'type'    => 'TINYINT',
                'default' => 0,
            ],
            'external_link' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('drops');
    }

    public function down()
    {
        $this->forge->dropTable('drops');
    }
}
