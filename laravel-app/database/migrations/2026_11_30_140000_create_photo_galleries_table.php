<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('photo_galleries', function (Blueprint $t) {
            $t->id(); $t->string('title'); $t->string('slug')->unique();
            $t->text('description')->nullable(); $t->string('cover_s3_key')->nullable();
            $t->date('event_date')->nullable(); $t->boolean('is_published')->default(false);
            $t->integer('sort_order')->default(0); $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('photo_galleries'); }
};
