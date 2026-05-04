<?php

namespace App\Models;

use CodeIgniter\Model;

class VariantOptionModel extends Model
{
    protected $table         = 'variant_options';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_id', 'option_name', 'sort_order'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function withValues(int $productId): array
    {
        $db      = \Config\Database::connect();
        $options = $this->where('product_id', $productId)
                        ->orderBy('sort_order', 'ASC')
                        ->findAll();

        foreach ($options as &$opt) {
            $opt['values'] = $db->table('variant_option_values')
                ->where('variant_option_id', $opt['id'])
                ->orderBy('sort_order', 'ASC')
                ->get()->getResultArray();
        }

        return $options;
    }
}
