<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMissingColumns extends Migration
{
    public function up()
    {
        // 1. Tambah kolom sku_id ke order_items
        //    sku_id menyimpan id varian produk yang dibeli customer
        if (!$this->db->fieldExists('sku_id', 'order_items')) {
            $this->forge->addColumn('order_items', [
                'sku_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'product_id',
                ],
            ]);
        }

        // 2. Tambah kolom varian_label ke order_items
        //    untuk menyimpan label varian yang dibeli (misal: "Merah / L")
        if (!$this->db->fieldExists('varian_label', 'order_items')) {
            $this->forge->addColumn('order_items', [
                'varian_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'sku_id',
                ],
            ]);
        }

        // 3. Tambah kolom reset_token ke customers (untuk fitur lupa password)
        if (!$this->db->fieldExists('reset_token', 'customers')) {
            $this->forge->addColumn('customers', [
                'reset_token' => [
                    'type'    => 'VARCHAR',
                    'constraint' => 100,
                    'null'    => true,
                    'default' => null,
                    'after'   => 'alamat',
                ],
            ]);
        }

        // 4. Tambah kolom reset_expires ke customers
        if (!$this->db->fieldExists('reset_expires', 'customers')) {
            $this->forge->addColumn('customers', [
                'reset_expires' => [
                    'type'    => 'DATETIME',
                    'null'    => true,
                    'default' => null,
                    'after'   => 'reset_token',
                ],
            ]);
        }
    }

    public function down()
    {
        // Rollback: hapus kolom yang ditambahkan
        $this->forge->dropColumn('order_items', 'sku_id');
        $this->forge->dropColumn('order_items', 'varian_label');
        $this->forge->dropColumn('customers', 'reset_token');
        $this->forge->dropColumn('customers', 'reset_expires');
    }
}
