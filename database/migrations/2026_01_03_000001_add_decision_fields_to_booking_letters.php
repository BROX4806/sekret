<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('booking_letters', function (Blueprint $t) {
            $t->foreignId('diputuskan_oleh')->nullable()->after('catatan')->constrained('users')->nullOnDelete();
            $t->timestamp('diputuskan_pada')->nullable()->after('diputuskan_oleh');
            $t->string('kode_validasi')->nullable()->after('diputuskan_pada');
        });
    }

    public function down(): void
    {
        Schema::table('booking_letters', function (Blueprint $t) {
            $t->dropForeign(['diputuskan_oleh']);
            $t->dropColumn(['diputuskan_oleh', 'diputuskan_pada', 'kode_validasi']);
        });
    }
};
