<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role sudah ada di model, tapi pastikan ada di DB
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('petugas')->after('password');
            }
            // link ke siswa (nullable, hanya untuk role siswa)
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->nullOnDelete()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropColumn('siswa_id');
        });
    }
};