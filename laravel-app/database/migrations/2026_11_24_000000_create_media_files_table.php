<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 64)->default('s3');
            $table->text('object_key'); $table->text('original_path')->nullable();
            $table->string('filename'); $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size_bytes');
            $table->string('sha256', 64)->nullable();
            $table->string('source', 32)->default('upload');
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('media_files'); }
};