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
        Schema::create('extra_news', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('navbar_id');
            $table->bigInteger('navbar_sub_id');
             $table->string('title');
             $table->string('heading');
             $table->string('slug');
            $table->string('by');
            $table->text('description');
            $table->string('image')->nullable();
            $table->boolean('status')->nullable();
            $table->string('priority')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extra_news');
    }
};
