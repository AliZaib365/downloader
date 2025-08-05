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
        Schema::create('downloader_analyzers', function (Blueprint $table) {
            $table->id();
            $table->string('user_ip')->nullable();
            $table->string('platform_name')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_success')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('downloader_analyzers');
    }
};
