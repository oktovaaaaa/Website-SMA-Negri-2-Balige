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
        Schema::create('beritas', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Judul berita
            $table->text('description'); // Deskripsi berita
            $table->string('image'); // Path gambar
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('beritas');
    }
};
