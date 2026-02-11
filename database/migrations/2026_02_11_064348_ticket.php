<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tikets', function (Blueprint $table) {
            $table->id(); // primary key
            $table->string('title'); // nama konser
            $table->decimal('price', 10, 2); // harga tiket, max 99999999.99
            $table->text('description'); // deskripsi konser
            $table->enum('status', ['available', 'sold'])->default('available'); // status tiket
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('tikets');
    }
};
