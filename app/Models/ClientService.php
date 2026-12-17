<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientService extends Model
{
    protected $fillable = [
        'user_id',
        'hosting_package_id',
        'type',
        'label',
        'status',
        'disk_used_mb',
        'bandwidth_used_mb',
        'billing_cycle_months',
        'expires_at',
        'suspended_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(HostingPackage::class, 'hosting_package_id');
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function databases(): HasMany
    {
        return $this->hasMany(ClientDatabase::class);
    }

    public function ftpAccounts(): HasMany
    {
        return $this->hasMany(FtpAccount::class);
    }

    public function vpsContainers(): HasMany
    {
        return $this->hasMany(VpsContainer::class);
    }
}
