<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VpsContainer extends Model
{
    protected $fillable = [
        'user_id',
        'client_service_id',
        'container_name',
        'hostname',
        'os_image',
        'ip_address',
        'ram_mb',
        'ram_used_mb',
        'disk_gb',
        'disk_used_mb',
        'cpu_percent',
        'ssh_hostname',
        'status',
        'uptime_seconds',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(ClientService::class, 'client_service_id');
    }
}
