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
        Schema::table('demos', function (Blueprint $table) {
            $table->string('storage_disk')->default('local')->after('file_name');
            $table->string('mime_type')->nullable()->after('preview_file_name');
            $table->unsignedBigInteger('file_size_bytes')->nullable()->after('mime_type');
            $table->unsignedInteger('duration_seconds')->nullable()->after('file_size_bytes');
            $table->unsignedSmallInteger('width')->nullable()->after('duration_seconds');
            $table->unsignedSmallInteger('height')->nullable()->after('width');
            $table->string('thumbnail_path')->nullable()->after('height');
            $table->string('transcode_status')->default('ready')->after('thumbnail_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demos', function (Blueprint $table) {
            $table->dropColumn([
                'storage_disk',
                'mime_type',
                'file_size_bytes',
                'duration_seconds',
                'width',
                'height',
                'thumbnail_path',
                'transcode_status',
            ]);
        });
    }
};
