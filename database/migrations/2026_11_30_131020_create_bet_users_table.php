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
        Schema::create('bet_users', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('bet_id');
            $table->foreignId('user_id');
            $table->integer('bet_amount')->nullable();
            $table->unsignedBigInteger('bet_item_id')->nullable();
            $table->boolean('condition_a');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bet_users');
    }
};
