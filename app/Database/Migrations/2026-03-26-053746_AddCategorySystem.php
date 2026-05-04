<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategorySystem extends Migration
{
    public function up()
    {
        // Buat tabel categories
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'deskripsi' => [
                'type' => 'TEXT',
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
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('categories', true); // true = IF NOT EXISTS

        // kategori_id sudah ada di CreateProductsTable - skip
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'kategori_id');
        $this->forge->dropTable('categories');
    }
}
