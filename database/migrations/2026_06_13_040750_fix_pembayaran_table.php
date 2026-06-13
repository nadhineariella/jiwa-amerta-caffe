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
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropForeign(['reservasi_id']);
            $table->dropColumn(['reservasi_id', 'metode', 'jumlah', 'bukti_transfer']);
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            $table->integer('total')->after('user_id')->default(0);
            $table->integer('diskon')->after('total')->default(0);
            $table->integer('final_total')->after('diskon')->default(0);
            $table->string('metode')->after('final_total')->default('transfer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'total', 'diskon', 'final_total']);
            $table->unsignedBigInteger('reservasi_id');
            $table->enum('metode', ['transfer', 'e-wallet']);
            $table->integer('jumlah');
            $table->string('bukti_transfer');
        });
    }
};
