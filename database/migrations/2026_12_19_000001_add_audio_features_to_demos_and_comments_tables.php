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
            $table->string('preview_file_name')->nullable()->after('file_name');
            $table->boolean('is_pinned')->default(false)->after('description');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->unsignedInteger('timestamp_seconds')->nullable()->after('comment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demos', function (Blueprint $table) {
            $table->dropColumn(['preview_file_name', 'is_pinned']);
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('timestamp_seconds');
        });
    }
};
