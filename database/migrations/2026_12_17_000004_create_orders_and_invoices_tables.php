<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hosting_package_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('duration_months')->default(1);
            $table->string('service_type', 20)->default('hosting'); // hosting, vps
            $table->string('domain_mode', 30)->default('subdomain'); // subdomain, custom_domain, vps
            $table->string('target_domain')->nullable();
            $table->string('vps_os', 40)->nullable();
            $table->string('vps_hostname', 100)->nullable();
            $table->unsignedInteger('total_amount');
            $table->string('status', 30)->default('pending_payment'); // pending_payment, pending_verification, approved, rejected
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->unsignedInteger('amount');
            $table->string('status', 30)->default('unpaid'); // unpaid, pending_verification, paid, overdue, cancelled
            $table->string('payment_method', 30)->nullable(); // qris, bank_transfer
            $table->string('payment_proof_path')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('orders');
    }
};
