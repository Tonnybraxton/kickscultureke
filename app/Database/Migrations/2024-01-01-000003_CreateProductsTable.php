<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'seller_id' => [
                'type'     => 'INT',
                'unsigned' => true,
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
            ],
            'colorway' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'sku' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'price_kes' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'price_usd' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'condition_rating' => [
                'type'       => 'ENUM',
                'constraint' => ['ds', 'vnds', 'used_good', 'vintage'],
                'default'    => 'ds',
            ],
            'sizes_available' => [
                'type'    => 'TEXT',
                'null'    => true,
                'comment' => 'Comma-separated US sizes',
            ],
            'gender' => [
                'type'       => 'ENUM',
                'constraint' => ['men', 'women', 'youth', 'unisex'],
                'null'       => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'verified' => [
                'type'    => 'TINYINT',
                'default' => 0,
            ],
            'discount_pct' => [
                'type'    => 'TINYINT',
                'default' => 0,
            ],
            'images' => [
                'type'    => 'JSON',
                'null'    => true,
                'comment' => 'Array of image paths',
            ],
            'county_origin' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'sold', 'pending', 'draft'],
                'default'    => 'draft',
            ],
            'views' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('seller_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
