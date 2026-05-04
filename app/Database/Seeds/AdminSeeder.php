<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Admin',
                'email'      => 'miftahmaulana@gmail.com',
                'password'   => password_hash('miftah123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Admin',
                'email'      => 'lukmanul@gmail.com',
                'password'   => password_hash('lukmanul123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Owner',
                'email'      => 'abdulrozak@gmail.com',
                'password'   => password_hash('kazor123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('admins')->insertBatch($data);
    }
}
