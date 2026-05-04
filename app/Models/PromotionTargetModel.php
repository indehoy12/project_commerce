<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionTargetModel extends Model
{
    protected $table         = 'promotion_targets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['promotion_id', 'target_type', 'target_id'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
