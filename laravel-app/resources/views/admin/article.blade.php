@extends('admin.layout')
@section('title', 'Raksts')
@section('content')
<h2>Raksts {{ $a->article_key }}</h2>
@foreach ($errors->all() as $m)<div class="er">{{ $m }}</div>@endforeach
<p><a href="{{ route('admin.articles.index') }}">← Visi raksti</a></p>
<form class="box" method="post" action="{{ route('admin.articles.update', $a->article_key) }}">@csrf
<p><strong>Nosaukums</strong><br><input name="title" value="{{ old('title', trim($a->title)) }}" size="70" required></p>
<p><strong>Teksts (HTML)</strong><br><textarea name="intro_html" rows="22" cols="100" required>{{ old('intro_html', $a->intro_html) }}</textarea></p>
<p><strong>Datums (kārtošanai)</strong> <input type="datetime-local" name="sort_at" value="{{ old('sort_at', $a->sort_at ? \Illuminate\Support\Carbon::parse($a->sort_at)->format('Y-m-d\TH:i') : '') }}"></p>
<p><label><input type="checkbox" name="published" value="1" @checked(old('published', $a->published))>Publicēts</label> <label><input type="checkbox" name="on_homepage" value="1" @checked(old('on_homepage', $a->on_homepage))>Rādīt sākumlapā</label> <strong>Secība</strong> <input name="homepage_position" value="{{ old('homepage_position', $a->homepage_position) }}" size="4"></p>
<button>Saglabāt</button>
</form>
<form class="box" method="post" action="{{ route('admin.articles.lift', $a->article_key) }}">@csrf<button>⬆ Pacelt augšā (datums = tagad)</button></form>
@endsection
<p><label><input type="checkbox" name="published" value="1" @checked(old('published', $a->published))>Publicēts</label> <label><input type="checkbox" name="on_homepage" value="1" @checked(old('on_homepage', $a->on_homepage))>Rādīt sākumlapā</label> <strong>Secība</strong> <input name="homepage_position" value="{{ old('homepage_position', $a->homepage_position) }}" size="4"></p>
<button>Saglabāt</button>
</form>
<form class="box" method="post" action="{{ route('admin.articles.lift', $a->article_key) }}">@csrf<button>⬆ Pacelt augšā (datums = tagad)</button></form>
@endsection
