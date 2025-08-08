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
        Schema::create('ayahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surah_id')->constrained('surahs')->onDelete('cascade');
            $table->integer('ayah');
            $table->integer('page');
            $table->decimal('quarter_hizb', 8, 2)->nullable();
            $table->integer('juz');
            $table->integer('manzil');
            $table->text('arabic');
            $table->text('kitabah')->nullable();
            $table->text('latin');
            $table->json('arabic_words')->nullable();
            $table->text('translation');
            $table->text('footnotes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ayahs');
    }
};
