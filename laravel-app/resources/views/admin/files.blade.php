@extends('admin.layout')
@section('title', 'S3 faili')
@section('content')
<h2>S3 faili – PDF/{{ $rel }}</h2>
@if ($error)<div class="er">{{ $error }}</div>@endif
@foreach ($errors->all() as $m)<div class="er">{{ $m }}</div>@endforeach
<p>@if ($rel !== '')<a href="{{ route('admin.files.index', ['dir' => dirname($rel) === '.' ? '' : dirname($rel)]) }}">↑ Augstāk</a>@else<a href="{{ route('admin.files.index') }}">PDF</a>@endif</p>
<div class="box">
@forelse ($dirs as $d)
<div>📁 <a href="{{ route('admin.files.index', ['dir' => trim($rel.'/'.$d, '/')]) }}">{{ $d }}</a></div>
@empty<small>Apakšmapju nav.</small>@endforelse
</div>
<form class="box" method="post" action="{{ route('admin.files.mkdir') }}">@csrf<input type="hidden" name="dir" value="{{ $rel }}"><strong>Jauna mape šeit: </strong><input name="name" placeholder="piem. lugsanas" required><button>Izveidot</button></form>
<form class="box" method="post" enctype="multipart/form-data" action="{{ route('admin.files.upload') }}">@csrf<input type="hidden" name="dir" value="{{ $rel }}"><strong>Augšupielādēt PDF šajā mapē: </strong><input type="file" name="files[]" accept="application/pdf" multiple required><button>Augšupielādēt</button></form>
<div class="box"><strong>Faili ({{ count($files) }})</strong>
@foreach ($files as $f)
<div>📄 {{ $f['name'] }} <small>({{ number_format($f['size'] / 1048576, 2) }} MB)@if (isset($used[$f['key']])) – izvēlnē: {{ $used[$f['key']] }}@endif</small></div>
@endforeach
</div>
@if ($rel !== '' && ! $error && count($dirs) === 0 && count($files) === 0)
<form class="box" method="post" action="{{ route('admin.files.rmdir') }}" onsubmit="return confirm('Dzēst tukšo mapi PDF/{{ $rel }} ?')">@csrf<input type="hidden" name="dir" value="{{ $rel }}"><button>Dzēst šo tukšo mapi</button></form>
@endif
@endsection
