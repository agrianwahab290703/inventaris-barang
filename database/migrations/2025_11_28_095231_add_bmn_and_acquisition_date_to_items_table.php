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
        Schema::table('items', function (Blueprint $table) {
            // Cek jika kolom belum ada sebelum menambahkan
            if (!Schema::hasColumn('items', 'nup')) {
                $table->string('nup')->nullable()->after('code'); // Nomor Urut Pencatatan
            }
            if (!Schema::hasColumn('items', 'jenis_bmn')) {
                $table->enum('jenis_bmn', ['TANAH', 'ALAT ANGKUTAN BERMOTOR', 'MESIN PERALATAN NON TIK', 'ASET TETAP LAINNYA', 'ASET TAK BERWUJUD'])->nullable()->after('name');
            }
            if (!Schema::hasColumn('items', 'merek')) {
                $table->string('merek')->nullable()->after('name');
            }
            if (!Schema::hasColumn('items', 'tanggal_akuisisi')) {
                $table->date('tanggal_akuisisi')->nullable()->after('location');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['nup', 'jenis_bmn', 'merek', 'tanggal_akuisisi']);
        });
    }
};
