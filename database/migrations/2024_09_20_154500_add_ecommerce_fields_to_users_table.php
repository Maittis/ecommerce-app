<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('avatar')->nullable()->after('phone');
            $table->enum('role', ['customer', 'admin', 'manager'])->default('customer')->after('avatar');
            $table->boolean('is_active')->default(true)->after('role');
            $table->text('billing_address')->nullable()->after('is_active');
            $table->text('shipping_address')->nullable()->after('billing_address');
            $table->string('city')->nullable()->after('shipping_address');
            $table->string('state')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('state');
            $table->string('country')->default('US')->after('postal_code');
            $table->date('date_of_birth')->nullable()->after('country');
            $table->string('gender')->nullable()->after('date_of_birth');
            $table->text('bio')->nullable()->after('gender');
            $table->json('preferences')->nullable()->after('bio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'avatar', 'role', 'is_active', 'billing_address',
                'shipping_address', 'city', 'state', 'postal_code', 'country',
                'date_of_birth', 'gender', 'bio', 'preferences'
            ]);
        });
    }
};
