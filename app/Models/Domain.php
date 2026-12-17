<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Domain extends Model
{
    protected $fillable = [
        'user_id',
        'client_service_id',
        'domain',
        'is_subdomain',
        'is_primary',
        'document_root',
        'php_version',
        'ssl_status',
        'force_https',
        'disk_used_mb',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_subdomain' => 'boolean',
            'is_primary' => 'boolean',
            'force_https' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(ClientService::class, 'client_service_id');
    }

    public function databases(): HasMany
    {
        return $this->hasMany(ClientDatabase::class);
    }
}
