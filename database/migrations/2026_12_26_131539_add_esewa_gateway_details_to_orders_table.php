<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('esewa_transaction_uuid')->nullable()->unique();
            $table->string('esewa_reference_code')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['esewa_transaction_uuid']);
            $table->dropColumn([
                'esewa_transaction_uuid',
                'esewa_reference_code'
            ]);
        });
    }
};