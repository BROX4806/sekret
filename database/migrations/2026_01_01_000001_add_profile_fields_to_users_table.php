<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('anggota')->after('email'); // pengurus | anggota
            $t->string('nim')->nullable()->after('role');
            $t->string('jabatan')->nullable()->after('nim');
            $t->string('no_hp')->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'nim', 'jabatan', 'no_hp']));
    }
};
