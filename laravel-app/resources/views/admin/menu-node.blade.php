@foreach ($items as $it)
<div id="p{{ $it->id }}" style="margin:6px 0 6px {{ $depth ? 22 : 0 }}px;border-left:3px solid #d9c7a3;padding-left:8px">
<form method="post" action="{{ route('admin.menus.items.update', [$menu->menu_key, $it->id]) }}" style="display:flex;gap:6px;flex-wrap:wrap">
@csrf
<input name="title" value="{{ $it->title }}" size="26">
<select name="kind">@foreach ($kinds as $k)<option value="{{ $k }}" @selected($it->kind === $k)>{{ $k }}</option>@endforeach</select>
<input name="url" value="{{ $it->url }}" placeholder="saite" size="18">
<input list="s3files" name="s3_key" value="{{ $it->s3_key }}" placeholder="S3 fails" size="14">
<select name="open_side">@foreach (['auto' => 'auto', 'left' => 'pa kreisi', 'right' => 'pa labi'] as $v => $l)<option value="{{ $v }}" @selected($it->open_side === $v)>{{ $l }}</option>@endforeach</select>
<label><input type="checkbox" name="is_visible" value="1" @checked($it->is_visible)> redzams</label>
<button>Saglabāt</button>@if ($it->kind === 'page' && $it->url) <a href="{{ route('admin.articles.edit', $it->url) }}">Rediģēt rakstu</a>@endif
</form>
<form method="post" action="{{ route('admin.menus.items.move', [$menu->menu_key, $it->id]) }}" style="margin:3px 0">
@csrf<button name="dir" value="up">↑</button> <button name="dir" value="down">↓</button></form>
@include('admin.menu-node', ['items' => $children[$it->id] ?? collect(), 'depth' => $depth + 1])
<details><summary>+ apakšpunkts</summary>
<form method="post" action="{{ route('admin.menus.items.store', $menu->menu_key) }}">
@csrf<input type="hidden" name="parent_id" value="{{ $it->id }}"><input type="hidden" name="open_side" value="auto"><input type="hidden" name="is_visible" value="1">
<input name="title" placeholder="Nosaukums" required>
<select name="kind">@foreach ($kinds as $k)<option>{{ $k }}</option>@endforeach</select>
<input name="url" placeholder="saite"><input list="s3files" name="s3_key" placeholder="S3 fails"><button>Pievienot</button>
</form></details>
</div>
@endforeach
