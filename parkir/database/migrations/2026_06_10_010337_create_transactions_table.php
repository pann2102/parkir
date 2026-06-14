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
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_lokasi');
            $table->foreign('id_lokasi')->references('id')->on('locations')->onUpdate('cascade')->onDelete('cascade');
            $table->string('no_tiket', 255)->unique();
            $table->string('no_polisi', 15);
            $table->unsignedBigInteger('id_jenis');
            $table->foreign('id_jenis')->references('id')->on('vehicle_types')->onUpdate('cascade')->onDelete('cascade');
            $table->dateTime('masuk');
            $table->dateTime('keluar');
            $table->integer('perjam_pertama')->default(0);
            $table->integer('perjam_berikutnya')->default(0);
            $table->integer('max_perhari')->default(0);
            $table->integer('total_jam')->default(0);
            $table->integer('total_bayar')->default(0);
            $table->timestamps();
           
        });      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
