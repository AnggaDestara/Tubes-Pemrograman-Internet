<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('dosen')->after('email');
            $table->string('nip')->nullable()->unique()->after('role');
            $table->foreignId('jabatan_id')->nullable()->after('nip')
                ->constrained('jabatans')->nullOnDelete();
            $table->boolean('aktif')->default(true)->after('jabatan_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jabatan_id');
            $table->dropUnique(['nip']);
            $table->dropColumn(['role', 'nip', 'aktif']);
        });
    }
};
