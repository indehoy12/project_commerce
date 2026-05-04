<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table      = 'orders';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'kode_order',
        'customer_id',
        'nama',
        'hp',
        'alamat',
        'total',
        'ongkir',
        'status',
        'metode_pembayaran',
        'bukti_bayar',
        'nama_bank',
        'no_rekening',
        'nama_pemilik_rekening',

        // Pembatalan
        'cancel_reason',
        'cancel_note',
        'cancelled_at',
        'cancelled_by',

        // Refund
        'refund_status',
        'refund_amount',
        'fee_cancel',
        'refund_nama',
        'refund_no_rek',
        'refund_bank',
        'refunded_at',
        'rejected_at',

        // Token refund (untuk link form rekening — admin cancel)
       'refund_token',
        'refund_rek_submitted_at',

        // Koordinat pengiriman (dari Leaflet Maps)
        'delivery_lat',
        'delivery_lng',
        'delivery_jarak',
    ];

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = true;
}
