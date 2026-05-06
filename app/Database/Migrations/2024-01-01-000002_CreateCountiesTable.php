<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCountiesTable extends Migration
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
                'constraint' => 100,
            ],
            'delivery_fee_kes' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 400,
            ],
            'estimated_days' => [
                'type'    => 'TINYINT',
                'default' => 3,
            ],
            'courier_partner' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'G4S',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('counties');
    }

    public function down()
    {
        $this->forge->dropTable('counties');
    }
}
