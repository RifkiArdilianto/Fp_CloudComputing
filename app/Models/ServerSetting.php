<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class ServerSetting extends Model
{
    protected $fillable = [
        'driver',
        'api_url',
        'api_token_encrypted',
        'feature_vps_enabled',
        'feature_powerdns_enabled',
        'node_name',
        'node_ip',
        'primary_domain',
        'nameserver_1',
        'nameserver_2',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'qris_image_path',
        'support_email',
        'support_whatsapp',
        'invoice_reminder_days',
        'suspend_grace_days',
        'send_email_reminders',
        'last_ping_status',
        'last_ping_at',
    ];

    protected function casts(): array
    {
        return [
            'feature_vps_enabled' => 'boolean',
            'feature_powerdns_enabled' => 'boolean',
            'send_email_reminders' => 'boolean',
            'last_ping_at' => 'datetime',
        ];
    }

    public static function current(): ?self
    {
        try {
            return static::query()->first();
        } catch (Throwable) {
            return null;
        }
    }

    public function recordConnectionCheck(bool $connected): void
    {
        if ($this->driver !== 'api') {
            return;
        }

        $this->update([
            'last_ping_status' => $connected ? 'online' : 'unreachable',
            'last_ping_at' => now(),
        ]);
    }

    public function setPlainApiToken(?string $token): void
    {
        $this->api_token_encrypted = filled($token) ? Crypt::encryptString($token) : null;
    }

    public function getPlainApiToken(): ?string
    {
        if (blank($this->api_token_encrypted)) {
            return null;
        }

        try {
            return Crypt::decryptString($this->api_token_encrypted);
        } catch (Throwable) {
            return null;
        }
    }
}
