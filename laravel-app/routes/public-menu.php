<?php
use Illuminate\Support\Facades\{DB, Route, Storage};
Route::domain('lielvardnieki.online')->get('/izvelnes-fails/{id}', function (int $id) {
    $key = DB::connection('duckdb')->table('menu_items')->where('id', $id)->where('kind', 'pdf')->where('is_visible', true)->value('s3_key');
    abort_unless($key, 404);
    $opts = ['ResponseContentType' => 'application/pdf', 'ResponseContentDisposition' => 'inline'];
    return redirect()->away(Storage::disk('s3')->temporaryUrl($key, now()->addMinutes(15), $opts));
})->name('menu.file');
Route::domain('lielvardnieki.online')->get('/lapa/{id}', function (int $id) {
    $db = DB::connection('duckdb');
    $key = $db->table('menu_items')->where('id', $id)->where('kind', 'page')->where('is_visible', true)->value('url');
    $a = $key ? $db->table('articles')->where('article_key', $key)->where('published', true)->first() : null;
    abort_unless($a, 404);
    return view('welcome', ['pageArticle' => $a]);
})->name('menu.page');
