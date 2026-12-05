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
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->string('no_telepon', 20)->nullable()->after('email');
            $table->string('role')->default('mahasiswa')->after('no_telepon');
            $table->string('nim', 10)->nullable()->unique()->after('role');
            $table->string('angkatan', 5)->nullable()->after('nim');
            $table->string('foto_profil')->nullable()->after('angkatan');
            $table->boolean('aktif')->default(true)->after('foto_profil');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'no_telepon',
                'role',
                'nim',
                'angkatan',
                'foto_profil',
                'aktif',
            ]);
        });
    }
};
