<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pegawais', function (Blueprint $table) {
    $table->id();
    $table->string('nama_pegawai');
    $table->string('nip')->unique();
    $table->string('jabatan');
    $table->string('departemen');
    $table->string('no_hp')->nullable();
    $table->enum('status',['Aktif','Nonaktif']);
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
