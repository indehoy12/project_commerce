<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use App\Filters\AuthAdmin;
use App\Filters\AuthCustomer;

class Filters extends BaseConfig
{
    public array $aliases = [
        'csrf'          => \CodeIgniter\Filters\CSRF::class,
        'toolbar'       => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot'      => \CodeIgniter\Filters\Honeypot::class,
        'invalidchars'  => \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,
        'authAdmin'     => AuthAdmin::class,
        'authCustomer'  => AuthCustomer::class,
    ];

    public array $globals = [
        'before' => [
            'csrf' => ['except' => [
                'shop/submit-batch-rating',
                'shop/konfirmasi-terima/*',
                'shop/batalkan-pesanan/*',
                'wishlist/toggle',
                'api/*',
                'refund/submit/*',
            ]],
        ],
        'after' => [
            'toolbar',
        ],
    ];

    public array $methods = [];
    public array $filters = [];
}
