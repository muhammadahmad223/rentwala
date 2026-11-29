@extends('layout')
@section('content')
<style>
    .spaces-settings{--spaces-brand:#0b6e6e;--spaces-muted:#6b7c80;color:#10343a;padding-bottom:.5rem}
    .spaces-settings .back-link{display:inline-flex;align-items:center;gap:.4rem;min-height:40px;margin-bottom:.8rem;color:var(--spaces-brand);font-size:.8rem;font-weight:700;text-decoration:none}
    .spaces-settings .page-head{display:flex;align-items:flex-end;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
    .spaces-settings .page-title{font-size:clamp(1.25rem,4vw,1.65rem);font-weight:800;letter-spacing:-.04em;line-height:1.15;margin:0;overflow-wrap:anywhere}
    .spaces-settings .page-subtitle{color:var(--spaces-muted);font-size:.78rem;margin:.3rem 0 0;overflow-wrap:anywhere}
    .spaces-settings .add-link{display:inline-flex;align-items:center;justify-content:center;gap:.35rem;flex:none;min-height:42px;padding:.45rem .7rem;border-radius:10px;background:var(--spaces-brand);color:#fff;text-decoration:none;font-size:.72rem;font-weight:750;white-space:normal;overflow-wrap:anywhere}
    .spaces-settings .space-list{display:grid;gap:.6rem}
    .spaces-settings .space-link{display:flex;align-items:center;gap:.7rem;min-width:0;padding:.8rem;border:1px solid #e1ebeb;border-radius:15px;background:#fff;color:#10343a;text-decoration:none;box-shadow:0 4px 13px #10343a09}
    .spaces-settings .space-link:hover{border-color:#a5cbc3;background:#fbfefd}
    .spaces-settings .space-icon{width:42px;height:42px;display:grid;place-items:center;flex:none;border-radius:13px;background:#e7f3f1;color:var(--spaces-brand);font-size:1.1rem}
    .spaces-settings .space-chevron{color:#8a9b9e;flex:none}
    .spaces-settings .space-main{min-width:0;flex:1}
    .spaces-settings .space-name{font-size:.84rem;font-weight:800;overflow-wrap:anywhere}
    .spaces-settings .space-detail{display:flex;flex-wrap:wrap;gap:.25rem .55rem;color:var(--spaces-muted);font-size:.68rem;margin-top:.18rem;overflow-wrap:anywhere}
    .spaces-settings .space-status{flex:none;color:#167548;background:#e7f7ec;border-radius:999px;padding:.3rem .45rem;font-size:.64rem;font-weight:750;text-align:center;overflow-wrap:anywhere}
    .spaces-settings .empty-state{padding:.95rem;border:1px dashed #cbdcda;border-radius:14px;background:#f8fcfb;color:var(--spaces-muted);font-size:.78rem}
    @media(max-width:360px){.spaces-settings .page-head{align-items:flex-start;flex-direction:column}.spaces-settings .add-link{width:100%}.spaces-settings .space-link{gap:.5rem;padding:.7rem}.spaces-settings .space-icon{width:36px;height:36px}}
</style>
<div class="spaces-settings">
    <a class="back-link" href="/settings"><i class="bi bi-arrow-left" aria-hidden="true"></i>Settings</a>
    <header class="page-head"><div><h1 class="page-title">{{ $u->word('spaces') }}</h1><p class="page-subtitle">Select a {{ strtolower($u->word('space')) }} to edit its details.</p></div><a class="add-link" href="/settings/spaces/create"><i class="bi bi-plus-lg" aria-hidden="true"></i>Add {{ ucfirst($u->word('space')) }}</a></header>
    <div class="space-list">
        @forelse($spaces as $space)
            <a class="space-link" href="/settings/spaces/{{ $space->id }}/edit">
                <span class="space-icon"><i class="bi bi-door-open" aria-hidden="true"></i></span>
                <span class="space-main"><span class="space-name d-block">{{ $space->name }}</span><span class="space-detail"><span>{{ $space->used }} {{ $space->used == 1 ? strtolower($u->word('person')) : strtolower($u->word('people')) }}</span>@if($u->business_type == 'hostel')<span>{{ $space->beds }} {{ $space->beds == 1 ? 'bed' : 'beds' }}</span>@endif<span>Rs {{ number_format($space->rent) }} {{ $u->business_type == 'hostel' ? 'per bed' : 'per month' }}</span></span></span>
                <span class="space-status">{{ $u->business_type == 'hostel' ? max(0, $space->beds - $space->used).' free' : ($space->used ? 'Occupied' : 'Available') }}</span>
                <i class="bi bi-chevron-right space-chevron" aria-hidden="true"></i>
            </a>
        @empty
            <div class="empty-state">No {{ strtolower($u->word('spaces')) }} yet. Add your first one to get started.</div>
        @endforelse
    </div>
</div>
@endsection
