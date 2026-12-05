<?php
use Illuminate\Support\Facades\{DB, Route, Storage};
Route::domain('lielvardnieki.online')->group(function () {
    Route::get('/foto-galerijas', function () {
        $galleries = DB::connection('duckdb')->table('photo_galleries')->where('is_published', true)->orderBy('sort_order')->orderByDesc('id')->get();
        foreach ($galleries as $gallery) {
            $key = $gallery->cover_s3_key ?: DB::connection('duckdb')->table('photo_gallery_items')->where('gallery_id', $gallery->id)->orderBy('sort_order')->value('s3_key');
            $gallery->cover_url = $key ? Storage::disk('s3')->temporaryUrl($key, now()->addMinutes(15)) : null;
        }
        return view('welcome', ['galleryPage'=>true, 'galleries'=>$galleries]);
    })->name('public.galleries.index');
    Route::get('/foto-galerijas/{slug}', function (string $slug) {
        $selectedGallery = DB::connection('duckdb')->table('photo_galleries')->where('slug', $slug)->where('is_published', true)->first();
        abort_unless($selectedGallery, 404);
        $photos = DB::connection('duckdb')->table('photo_gallery_items')->where('gallery_id', $selectedGallery->id)->orderBy('sort_order')->get();
        foreach ($photos as $photo) $photo->url = Storage::disk('s3')->temporaryUrl($photo->s3_key, now()->addMinutes(15));
        return view('welcome', ['galleryPage'=>true, 'selectedGallery'=>$selectedGallery, 'photos'=>$photos]);
    })->name('public.galleries.show');
});
