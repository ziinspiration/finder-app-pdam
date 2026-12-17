<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->string('no_sambungan', 32)->primary();
            $table->string('nama', 255)->nullable()->index();
            $table->text('alamat')->nullable();
            $table->string('kode_golongan', 255)->nullable();
            $table->string('nama_golongan', 255)->nullable();
            $table->string('kode_diameter', 255)->nullable();
            $table->string('nama_diameter', 255)->nullable();
            $table->string('kode_rayon', 255)->nullable();
            $table->string('nama_rayon', 255)->nullable();
            $table->string('kode_wilayah', 255)->nullable();
            $table->string('nama_wilayah', 255)->nullable();
            $table->string('kode_kelurahan', 255)->nullable();
            $table->string('nama_kelurahan', 255)->nullable();
            $table->string('nama_kecamatan', 255)->nullable();
            $table->string('no_rekening', 255)->nullable();
            $table->string('no_seri_meter', 255)->nullable()->index();
            $table->string('nama_kolektif', 255)->nullable();
            $table->string('nama_flag', 255)->nullable();
            $table->string('nama_status', 255)->nullable();
            $table->decimal('latitude', 12, 9)->nullable();
            $table->decimal('longitude', 12, 9)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pelanggan'); }
};
