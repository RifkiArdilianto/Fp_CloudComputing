<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HostingPackage extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'tagline',
        'price_monthly',
        'max_websites',
        'disk_mb',
        'ram_mb',
        'cpu_cores',
        'bandwidth_gb',
        'max_databases',
        'max_ftp_accounts',
        'default_php_version',
        'is_popular',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_popular' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function clientServices(): HasMany
    {
        return $this->hasMany(ClientService::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
