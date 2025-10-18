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
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('pengajuan_user_id')->nullable()->constrained('pengajuans')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->text('answer_text');
            $table->integer('score_independent')->nullable();
            $table->integer('score_assement')->nullable();
            $table->text('note_supervisor')->nullable();
            $table->text('url_link')->nullable();
            $table->string('status_user')->nullable();
            $table->string('status_sp')->nullable();
            $table->enum('is_draft', ['true', 'false']);
            $table->foreignId('graded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
