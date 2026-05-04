<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateRatingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'product_id' => ['type' => 'INT'],
            'order_id'   => ['type' => 'INT'],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'rating'     => ['type' => 'TINYINT'],
            'komentar'   => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ratings');
    }

    public function down()
    {
        $this->forge->dropTable('ratings');
    }
}
