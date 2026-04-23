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
        Schema::table('debts', function (Blueprint $table) {
            $table->integer('tenor')->nullable()->comment('Lama cicilan dalam bulan');
            $table->integer('due_day')->nullable()->comment('Tanggal jatuh tempo tiap bulan (1-31)');
            $table->decimal('monthly_installment', 15, 2)->nullable()->comment('Jumlah cicilan per bulan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('debts', function (Blueprint $table) {
            $table->dropColumn(['tenor', 'due_day', 'monthly_installment']);
        });
    }
};
