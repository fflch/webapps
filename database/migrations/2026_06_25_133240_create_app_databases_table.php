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
        Schema::create('app_databases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->nullable()->constrained();
            // tipo do servidor: chave de config('webapps.database_drivers')
            $table->string('driver');
            $table->string('name');
            $table->string('username');
            $table->string('password');
            $table->timestamps();

            $table->unique(['driver', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_databases');
    }
};
