<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table            = 'customers';
    protected $primaryKey       = 'id';
    protected $allowedFields = [
     'nama', 'email', 'password', 'no_hp', 'alamat',
     'reset_token', 'reset_expires'  // ← tambah ini
];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }
}
