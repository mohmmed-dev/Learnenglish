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
        Schema::table('playlists', function (Blueprint $table) {
            $table->string('level')->nullable();
            $table->string('youtube_channel_id')->default('@');
            $table->integer('ai_transcription_status')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('playlists', function (Blueprint $table) {
            $table->dropColumn('level');
            $table->dropColumn('youtube_channel_id');
            $table->dropColumn('ai_transcription_status');
        });
    }
};
