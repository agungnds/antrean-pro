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
        Schema::create('queue_histories', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->string('prefix', 10);
            $table->unsignedInteger('number');
            $table->timestamps();

            $table->index(['email', 'prefix']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_histories');
    }
};
