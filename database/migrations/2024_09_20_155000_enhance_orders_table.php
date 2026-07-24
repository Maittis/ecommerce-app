<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->unique()->nullable();
            $table->string('currency')->default('USD');
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('shipping_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->foreignId('shipped_by')->nullable()->constrained('users');
            $table->string('tracking_number')->nullable();
            $table->string('shipping_method')->default('standard');
            $table->string('billing_email')->nullable();
            $table->string('billing_phone')->nullable();
            $table->index(['status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_number', 'currency', 'tax_amount', 'shipping_amount',
                'discount_amount', 'coupon_code', 'notes', 'shipped_at',
                'delivered_at', 'shipped_by', 'tracking_number', 'shipping_method',
                'billing_email', 'billing_phone'
            ]);
        });
    }
};
