<style>
.fg{position:relative;z-index:1;max-width:1400px;margin:auto;padding:0 12px 20px;font-family:Georgia,serif}
.fg-banner{display:block;width:100%;max-width:850px;height:auto;margin:-60px auto 0}
.fg-grid{display:grid;grid-template-columns:repeat(4,minmax(0,180px));gap:15px;margin-top:12px}
.fg-card{position:relative;aspect-ratio:391/436;background:url("{{ asset('images/foto-galerijas/02_galerijas_kartite.png') }}") center/100% 100% no-repeat}
.fg-cover{position:absolute;left:5%;top:3%;width:90%;height:53%;object-fit:contain}
.fg-title{position:absolute;top:60%;left:5%;width:90%;text-align:center;color:#82253c;font:bold italic clamp(11px,1vw,17px) Georgia;overflow-wrap:anywhere}
.fg-camera{position:absolute;top:81%;left:39%;width:22%;display:block}.fg-camera img{width:100%;height:auto;display:block}
.fg-footer{display:flex;align-items:center;justify-content:center;margin-top:22px}.fg-footer .orn{width:41%;height:auto}.fg-footer .cross{width:18%;height:auto;transform:translateY(-22px)}.fg-footer .orn:last-child{transform:scaleX(-1)}
.fg-photos{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}.fg-photos img{display:block;width:100%;height:auto}
@media(max-width:900px){.fg-grid{grid-template-columns:repeat(2,1fr)}}@media(max-width:500px){.fg-grid,.fg-photos{grid-template-columns:1fr}}
</style>
<section class="fg"><img class="fg-banner" src="{{ asset('images/foto-galerijas/01_ieksejais_baneris.png') }}" alt="Foto galerijas">
@isset($selectedGallery)<h2>{{ $selectedGallery->title }}</h2><p><a href="{{ route('public.galleries.index') }}">Atpakaļ pie galerijām</a></p><div class="fg-photos">@foreach($photos as $photo)<a href="{{ $photo->url }}"><img src="{{ $photo->url }}" alt="{{ $photo->alt_text ?: 'Fotogrāfija' }}" loading="lazy"></a>@endforeach</div>
@else <div class="fg-grid">@if($galleries->isEmpty())
@for($i = 1; $i <= 4; $i++)
<article class="fg-card"><h2 class="fg-title">Testa galerija {{ $i }}</h2>
<span class="fg-camera"><img src="{{ asset('images/foto-galerijas/06_fotoaparata_ikona.png') }}" alt="Fotoaparāts"></span></article>
@endfor
@endif
@foreach($galleries as $gallery)<article class="fg-card">@if($gallery->cover_url)<img class="fg-cover" src="{{ $gallery->cover_url }}" alt="{{ $gallery->title }}" loading="lazy">@endif<h2 class="fg-title">{{ $gallery->title }}</h2><a class="fg-camera" href="{{ route('public.galleries.show',['slug'=>$gallery->slug]) }}" aria-label="Atvērt galeriju {{ $gallery->title }}"><img src="{{ asset('images/foto-galerijas/06_fotoaparata_ikona.png') }}" alt="Atvērt galeriju"></a></article>@endforeach</div>@endisset
<footer class="fg-footer"><img class="orn" src="{{ asset('images/foto-galerijas/04a_apaksejais_ornaments_kreisais.png') }}" alt=""><img class="cross" src="{{ asset('images/foto-galerijas/05_krucifikss.png') }}" alt=""><img class="orn" src="{{ asset('images/foto-galerijas/04b_apaksejais_ornaments_labais.png') }}" alt=""></footer></section>