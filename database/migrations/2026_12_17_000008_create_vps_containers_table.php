<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vps_containers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('container_name', 64)->unique();
            $table->string('hostname', 100)->nullable();
            $table->string('os_image', 50)->default('ubuntu-24.04');
            $table->string('ip_address', 45)->nullable();
            $table->unsignedInteger('ram_mb')->default(256);
            $table->unsignedInteger('ram_used_mb')->default(0);
            $table->unsignedInteger('disk_gb')->default(5);
            $table->unsignedInteger('disk_used_mb')->default(0);
            $table->unsignedTinyInteger('cpu_percent')->default(0);
            $table->string('ssh_hostname')->nullable();
            $table->string('status', 20)->default('running'); // running, stopped, suspended, provisioning
            $table->unsignedBigInteger('uptime_seconds')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vps_containers');
    }
};
