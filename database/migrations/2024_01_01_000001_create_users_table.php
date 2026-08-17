<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        // Jangan buat tabel users jika sudah ada
        if (!Schema::hasTable('users')) {

            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('username')->unique();
                $table->string('password');
                $table->string('name');
                $table->enum('role', ['admin'])->default('admin');
                $table->timestamps();
            });

        }
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }

};