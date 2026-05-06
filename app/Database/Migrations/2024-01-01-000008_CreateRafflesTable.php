<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRafflesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'drop_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'entries_limit' => [
                'type'    => 'INT',
                'default' => 500,
            ],
            'entry_fee_kes' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 100,
            ],
            'draw_date' => [
                'type' => 'DATETIME',
            ],
            'winner_user_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['open', 'closed', 'drawn'],
                'default'    => 'open',
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('drop_id', 'drops', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('raffles');
    }

    public function down()
    {
        $this->forge->dropTable('raffles');
    }
}
