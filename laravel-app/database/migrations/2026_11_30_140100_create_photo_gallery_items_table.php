<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('photo_gallery_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('gallery_id')->index();
            $t->string('s3_key'); $t->string('title')->nullable();
            $t->string('alt_text')->nullable(); $t->text('description')->nullable();
            $t->boolean('is_cover')->default(false); $t->integer('sort_order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('photo_gallery_items'); }
};
