<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hosting_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 20)->default('hosting'); // hosting, vps
            $table->string('tagline')->nullable();
            $table->unsignedInteger('price_monthly');
            $table->unsignedInteger('max_websites')->default(1);
            $table->unsignedInteger('disk_mb')->default(1024);
            $table->unsignedInteger('ram_mb')->nullable();
            $table->unsignedTinyInteger('cpu_cores')->default(1);
            $table->unsignedInteger('bandwidth_gb')->default(100);
            $table->unsignedInteger('max_databases')->default(1);
            $table->unsignedInteger('max_ftp_accounts')->default(1);
            $table->string('default_php_version', 10)->default('8.3');
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hosting_packages');
    }
};
