<?php

namespace App\Models;

use CodeIgniter\Model;

class VariantOptionValueModel extends Model
{
    protected $table         = 'variant_option_values';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['variant_option_id', 'value', 'sort_order'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
