<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_settings', function (Blueprint $table) {
            $table->id();
            $table->string('driver', 20)->default('mock'); // mock, api
            $table->string('api_url')->nullable();
            $table->text('api_token_encrypted')->nullable();
            $table->boolean('feature_vps_enabled')->default(false);
            $table->boolean('feature_powerdns_enabled')->default(false);
            $table->string('node_name')->default('hosting-server');
            $table->string('node_ip', 45)->default('10.153.204.112');
            $table->string('primary_domain')->default('cloudcuy.my.id');
            $table->string('nameserver_1')->default('ns1.cloudcuy.my.id');
            $table->string('nameserver_2')->default('ns2.cloudcuy.my.id');
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_holder')->nullable();
            $table->string('qris_image_path')->nullable();
            $table->string('support_email')->default('admin@cloudcuy.my.id');
            $table->string('support_whatsapp', 30)->nullable();
            $table->unsignedTinyInteger('invoice_reminder_days')->default(7);
            $table->unsignedTinyInteger('suspend_grace_days')->default(3);
            $table->boolean('send_email_reminders')->default(true);
            $table->string('last_ping_status', 30)->nullable();
            $table->timestamp('last_ping_at')->nullable();
            $table->timestamps();
        });

        Schema::create('provisioning_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('driver', 20)->default('mock');
            $table->string('service', 50)->default('cloudcuy panel');
            $table->string('level', 20)->default('info'); // info, ok, warn, error
            $table->string('action', 100);
            $table->text('message');
            $table->json('payload')->nullable();
            $table->json('response')->nullable();
            $table->string('status', 20)->default('success'); // success, failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provisioning_logs');
        Schema::dropIfExists('server_settings');
    }
};
