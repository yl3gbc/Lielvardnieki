<ul class="joomla-submenu">
@foreach($items as $entry)
@php($nested = $all->where('parent_id', $entry->id))
<li>
@if($nested->isNotEmpty())
<details{{ (int) request()->route('id') && ((int) request()->route('id') === (int) $entry->id || $nested->contains('id', (int) request()->route('id'))) ? ' open' : '' }}>
<summary>@if($entry->kind === 'page' && $entry->url)<a href="{{ route('menu.page', $entry->id) }}">{{ $entry->title }}</a>@else{{ $entry->title }}@endif</summary>
@include('joomla-menu-nodes', ['items' => $nested, 'all' => $all])
</details>
@elseif($entry->kind === 'pdf' && $entry->s3_key)
<a href="{{ route('menu.file', $entry->id) }}" target="_blank" rel="noopener">{{ $entry->title }}</a>
@elseif($entry->kind === 'page' && $entry->url)
<a href="{{ route('menu.page', $entry->id) }}">{{ $entry->title }}</a>
@elseif($entry->kind === 'external' && $entry->url)
<a href="{{ $entry->url }}" target="_blank" rel="noopener">{{ $entry->title }}</a>
@elseif($entry->kind === 'route' && $entry->url && \Illuminate\Support\Facades\Route::has($entry->url))
<a href="{{ route($entry->url) }}">{{ $entry->title }}</a>
@else
<span>{{ $entry->title }}</span>
@endif
</li>
@endforeach
</ul>
