<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('domain')->unique();
            $table->boolean('is_subdomain')->default(false);
            $table->boolean('is_primary')->default(false);
            $table->string('document_root');
            $table->string('php_version', 10)->default('8.3');
            $table->string('ssl_status', 20)->default('active'); // active, pending, inactive
            $table->boolean('force_https')->default(true);
            $table->unsignedInteger('disk_used_mb')->default(0);
            $table->string('status', 20)->default('active'); // active, suspended
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
