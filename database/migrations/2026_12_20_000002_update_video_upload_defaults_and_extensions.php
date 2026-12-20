<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('maxFileSize')->default(500)->change();
        });

        // Upgrade existing accounts still on the legacy 15 MB audio default.
        DB::table('users')
            ->where('maxFileSize', 15)
            ->update(['maxFileSize' => 500]);

        // Update seeded extension plans from audio-only to video + audio formats.
        DB::table('allow_upload_extension')
            ->where('id', 1)
            ->update(['extensions' => 'mp4,mov,webm,m4v,mp3']);

        DB::table('allow_upload_extension')
            ->where('id', 2)
            ->update(['extensions' => 'mp4,mov,webm,mkv,avi,m4v,mp3,aac,m4a,flac,wav']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('maxFileSize')->default(15)->change();
        });
    }
};
