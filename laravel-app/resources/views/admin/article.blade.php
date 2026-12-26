@extends('admin.layout')
@section('title', $a ? 'Raksts' : 'Jauns raksts')
@section('content')
<h2>{{ $a ? 'Raksts '.$a->article_key : 'Jauns raksts' }}</h2>
<p><a href="{{ route('admin.articles.index') }}">← Visi raksti</a></p>
<form class="box" method="post" action="{{ $a ? route('admin.articles.update', $a->article_key) : route('admin.articles.store') }}">@csrf
<p><strong>Nosaukums</strong><br><input name="title" value="{{ old('title', trim((string) $a?->title)) }}" size="70" required></p>
<p><strong>Kategorija</strong> <select name="category_key"><option value="">(bez kategorijas)</option>@foreach ($cats as $c)<option value="{{ $c->category_key }}" @selected(old('category_key', $a?->category_key ?? request('kat')) === $c->category_key)>{{ trim($c->title) }}</option>@endforeach</select></p>
<p><strong>Ievads / teksts (HTML)</strong><br><textarea name="intro_html" rows="14" cols="100" class="wys">{{ old('intro_html', $a?->intro_html) }}</textarea></p>
<p><strong>Turpinājums (HTML, nav obligāts)</strong><br><textarea name="body_html" rows="10" cols="100" class="wys">{{ old('body_html', $a?->body_html) }}</textarea></p>
<p><strong>Datums (kārtošanai)</strong> <input type="datetime-local" name="sort_at" value="{{ old('sort_at', $a?->sort_at ? \Illuminate\Support\Carbon::parse($a->sort_at)->format('Y-m-d\TH:i') : '') }}"></p>
<p><label><input type="checkbox" name="published" value="1" @checked(old('published', $a ? $a->published : true))> Publicēts</label> <label><input type="checkbox" name="on_homepage" value="1" @checked(old('on_homepage', $a?->on_homepage))> Rādīt sākumlapā</label> <strong>Secība</strong> <input name="homepage_position" value="{{ old('homepage_position', $a?->homepage_position) }}" size="4"></p>
<button>{{ $a ? 'Saglabāt' : 'Izveidot rakstu' }}</button>
</form>
@if ($a)
<form class="box" method="post" action="{{ route('admin.articles.lift', $a->article_key) }}">@csrf<button>⬆ Pacelt augšā (datums = tagad)</button></form>
@endif
<script src="/vendor/tinymce/tinymce.min.js"></script>
<script src="/js/admin-editor.js"></script>
<script>lvEditor('textarea.wys');</script>
@endsection
