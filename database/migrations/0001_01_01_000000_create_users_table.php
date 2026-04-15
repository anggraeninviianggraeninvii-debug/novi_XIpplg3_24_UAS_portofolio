<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Novi Anggraeni');
            $table->string('title')->default('Database & Web Developer');
            $table->text('about');
            $table->string('profile_image')->default('images/foto.jpeg');
            $table->string('footer_text')->default('SMKN 4 Tasikmalaya - PPLG');
            $table->string('motto')->default('Mengelola data untuk masa depan yang lebih baik');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('portfolios');
    }
};