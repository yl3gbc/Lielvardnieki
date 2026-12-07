<!doctype html>
<html lang="lv"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title') – Administrācija</title>
<style>*{box-sizing:border-box}body{margin:0;font:15px Arial,sans-serif;background:#f3f7fd;color:#10254a}
.top{height:54px;background:linear-gradient(100deg,#061b3c,#12518f);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 25px}
.top button{background:none;color:#fff;border:0;cursor:pointer}.top form{display:inline}
.layout{display:flex;min-height:calc(100vh - 54px)}aside{width:265px;flex-shrink:0;background:#ebf3fc;border-right:1px solid #c7d8ed;padding:22px 13px}
nav a,nav span{display:block;padding:12px;margin:5px 0;border-radius:9px;text-decoration:none;color:#17375e}nav span{color:#61728b}nav .active{background:#154d90;color:#fff}
nav h4{margin:20px 9px 10px}main{flex:1;min-width:0;padding:26px 34px}
.box{background:#fff;border:1px solid #c7d9ed;border-radius:12px;padding:14px 16px;margin-bottom:14px}
input,select{padding:6px;border:1px solid #9db6d6;border-radius:5px;font:inherit}
button{background:#154d90;color:#fff;border:0;border-radius:5px;padding:7px 14px;cursor:pointer;font:inherit}
.ok{background:#e3f4e6;border:1px solid #8cc79a;padding:8px 12px;border-radius:6px;margin-bottom:12px}
.er{background:#fbe4e4;border:1px solid #d49a9a;padding:8px 12px;border-radius:6px;margin-bottom:12px}</style>@if (auth()->user()->role === 'priest')<style>body{background:#fbf7f2;font-family:Georgia,serif;color:#3a1218}.top{background:#fff;color:#6b1020;border-bottom:1px solid #e5d3d3}.top button{color:#6b1020}aside{background:#7a0f26;border-right:0}nav a,nav span{color:#fff}nav span{color:#e8c9cf}nav .active{background:#9a2a40}nav h4{color:#f1d9dd}.box{border-color:#e7d9cc}button{background:#7a0f26}</style>@endif</head>
<body><header class="top"><strong>✝ Lielvardnieki – Administrācija</strong><div>{{ auth()->user()->role === 'super_admin' ? '♛ Super Admin' : 'Priesteris' }} · {{ auth()->user()->name }} <form method="POST" action="{{ route('admin.logout') }}">@csrf <button type="submit">⇥ Iziet</button></form></div></header>
<div class="layout"><aside>@if (auth()->user()->role === 'priest')<div style="text-align:center;color:#fff;padding:8px 6px 18px;font-size:17px;line-height:1.4;border-bottom:1px solid #a6475a;margin-bottom:10px;"><img src="/admin-img/baznica-256.png" alt="" style="width:84px;height:84px"><br>Lielvārdes<br>Svētā Krusta<br><small>Romas katoļu draudze</small></div>@endif<nav><h4>Satura pārvaldība</h4><a class="{{ request()->routeIs('admin.panel') ? 'active' : '' }}" href="{{ route('admin.panel') }}">⌂ Sākums</a><a class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}" href="{{ route('admin.menus.index') }}">☷ Izvēlnes</a><span>▤ Raksti</span>@if (auth()->user()->role === 'priest')<span>＋ Jauns raksts</span><span>★ Izceltais raksts</span>@endif<span>▱ Kategorijas</span><a class="{{ request()->routeIs('admin.calendar.*') ? 'active' : '' }}" href="{{ route('admin.calendar.index') }}">✠ Liturģiskais kalendārs</a><a href="{{ route('admin.files.index') }}">▧ S3 faili</a>
@if (auth()->user()->role === 'super_admin')<h4>Lietotāji</h4><a href="{{ route('admin.priest') }}">♙ Priestera konts</a>@endif</nav>@if (auth()->user()->role === 'priest')<div style="color:#f1d9dd;text-align:center;font-style:italic;margin-top:40px;padding:14px;border-top:1px solid #a6475a"><img src="/admin-img/bikeris-256.png" alt="" style="width:90px;height:90px;display:block;margin:0 auto 8px">„Lai viss, ko darām, notiek Dieva godam.”<br>(1 Kor 10,31)</div>@endif</aside>
<main>
@if (session('status'))<div class="ok">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="er">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')
</main></div></body></html>
