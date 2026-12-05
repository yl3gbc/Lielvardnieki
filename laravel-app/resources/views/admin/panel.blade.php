@if (auth()->user()?->role === 'super_admin')
@include('admin.super-admin')
@else
@include('admin.priest-home')
@endif
