<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('media_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_file_id')->constrained('media_files')->restrictOnDelete();
            $table->string('target_type', 40); $table->unsignedBigInteger('target_id');
            $table->string('usage', 32)->default('attachment');
            $table->text('original_url')->nullable();
            $table->unsignedInteger('position')->default(0); $table->timestamps();
            $table->index(['target_type', 'target_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('media_links'); }
};