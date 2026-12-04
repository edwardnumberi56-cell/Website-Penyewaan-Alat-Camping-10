<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE alats DROP CONSTRAINT IF EXISTS alats_kategori_check');
        }

        Schema::table('alats', function (Blueprint $table) {
            $table->string('kategori')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $legacyCategories = ['Tenda', 'Tas & Carrier', 'Alat Masak', 'Penerangan', 'Sleeping Gear'];

        if (DB::table('alats')->whereNotIn('kategori', $legacyCategories)->exists()) {
            throw new RuntimeException('Kategori baru masih digunakan; ubah semua kategori ke nilai lama sebelum rollback.');
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                "ALTER TABLE alats ADD CONSTRAINT alats_kategori_check CHECK (kategori IN ('Tenda', 'Tas & Carrier', 'Alat Masak', 'Penerangan', 'Sleeping Gear'))"
            );

            return;
        }

        Schema::table('alats', function (Blueprint $table) use ($legacyCategories) {
            $table->enum('kategori', $legacyCategories)->nullable(false)->change();
        });
    }
};
