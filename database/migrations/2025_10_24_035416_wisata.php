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

        Schema::create('wisata', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('lokasi');
            $table->text("deskripsi");
            $table->enum('kategori', [
                'Transportasi',
                'Akomodasi',
                'Kuliner',
                'Oleh-Oleh',
                'Wisata',
                'Kesehatan',
                'Sarana Umum',
                'Rumah Ibadah'
            ]);
            $table->string('latitude');
            $table->string('longitude');
            $table->integer('jumlah_like');
            $table->text('link_google_map');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisata');
    }
};
