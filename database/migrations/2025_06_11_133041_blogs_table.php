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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable(false);
            $table->string('title')->nullable(true)->default(null);
            $table->date('date')->nullable(true)->default(null);
            $table->string('short_description')->nullable(true)->default(null);
            $table->string('description')->nullable(true)->default(null);
            $table->string('meta_title')->nullable(true)->default(null);
            $table->string('meta_description')->nullable(true)->default(null);
            $table->string('meta_keyword')->nullable(true)->default(null);
            $table->string('slug')->unique()->nullable();
            $table->enum('slide_status',["live","disabled"])->nullable(false)->default("disabled");
            $table->integer('slide_sorting')->nullable(false)->default("1")->index("slide_sorting_index");
            $table->tinyInteger('status')->default('1')->nullable(false);
            $table->bigInteger("created_by")->nullable(true);
            $table->bigInteger("updated_by")->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
