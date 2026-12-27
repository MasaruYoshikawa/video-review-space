<?php

use App\Models\Demo;
use App\Models\User;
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
        Schema::create('demo_ai_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Demo::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class, 'requested_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->string('focus', 40)->default('general');
            $table->string('locale', 10)->default('ja');
            $table->string('model', 80)->nullable();
            $table->unsignedTinyInteger('overall_score')->nullable();
            $table->text('summary')->nullable();
            $table->json('strengths')->nullable();
            $table->json('suggestions')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['demo_id', 'created_at']);
            $table->index(['requested_by_user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demo_ai_reviews');
    }
};
