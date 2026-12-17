<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hosting_package_id')->constrained()->restrictOnDelete();
            $table->string('type', 20)->default('hosting'); // hosting, vps
            $table->string('label');
            $table->string('status', 20)->default('active'); // active, suspended, pending, terminated
            $table->unsignedInteger('disk_used_mb')->default(0);
            $table->unsignedInteger('bandwidth_used_mb')->default(0);
            $table->unsignedTinyInteger('billing_cycle_months')->default(1);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_services');
    }
};
