@extends('layout')
@section('content')
<style>
    .space-form-ui{--form-brand:#0b6e6e;--form-muted:#6b7c80;color:#10343a;padding-bottom:.5rem}
    .space-form-ui .back-link{display:inline-flex;align-items:center;gap:.4rem;min-height:40px;margin-bottom:.8rem;color:var(--form-brand);font-size:.8rem;font-weight:700;text-decoration:none}
    .space-form-ui .page-title{font-size:clamp(1.25rem,4vw,1.65rem);font-weight:800;letter-spacing:-.04em;line-height:1.15;margin:0;overflow-wrap:anywhere}
    .space-form-ui .page-subtitle{color:var(--form-muted);font-size:.78rem;margin:.3rem 0 1rem;overflow-wrap:anywhere}
    .space-form-ui .form-card{padding:1rem;border:1px solid #e1ebeb;border-radius:16px;background:#fff;box-shadow:0 5px 16px #10343a0b}
    .space-form-ui .form-label{display:block;color:#385258;font-size:.78rem;font-weight:700;margin-bottom:.3rem;overflow-wrap:anywhere}
    .space-form-ui .form-control{width:100%;max-width:100%;min-width:0;min-height:50px;border-color:#d6e1e2;border-radius:11px;font-size:.9rem}
    .space-form-ui .form-control:focus{border-color:#73aaa1;box-shadow:0 0 0 .2rem #0b6e6e18}
    .space-form-ui .save-button,.space-form-ui .delete-button{width:100%;min-height:46px;border-radius:11px;font-size:.8rem;font-weight:750;white-space:normal;overflow-wrap:anywhere}
    .space-form-ui .save-button{background:var(--form-brand);border-color:var(--form-brand)}
    .space-form-ui .delete-form{margin-top:.6rem}
    @media(min-width:768px){.space-form-ui .form-card{max-width:640px;padding:1.2rem}.space-form-ui .save-button,.space-form-ui .delete-button{width:auto;min-width:180px}.space-form-ui .delete-form{display:inline-block;margin:0 0 0 .5rem}}
</style>
<div class="space-form-ui">
    <a class="back-link" href="/settings/spaces"><i class="bi bi-arrow-left" aria-hidden="true"></i>{{ $u->word('spaces') }}</a>
    <header><h1 class="page-title">{{ $space->name }}</h1><p class="page-subtitle">Update this {{ strtolower($u->word('space')) }} and save your changes.</p></header>
    <form method="POST" action="/spaces/{{ $space->id }}" class="form-card">@csrf @method('PUT')
        <div class="mb-3"><label class="form-label" for="name">{{ ucfirst($u->word('space')) }} name</label><input id="name" class="form-control" name="name" value="{{ old('name', $space->name) }}" maxlength="60" required></div>
        @if($u->business_type == 'hostel')<div class="mb-3"><label class="form-label" for="beds">Total beds</label><input id="beds" type="number" min="1" max="50" class="form-control" name="beds" value="{{ old('beds', $space->beds) }}" required></div>@endif
        <div class="mb-3"><label class="form-label" for="rent">{{ $u->business_type == 'hostel' ? 'Rent per bed' : 'Rent per month' }} (Rs)</label><input id="rent" type="number" min="0" class="form-control" name="rent" value="{{ old('rent', $space->rent) }}" required></div>
        <div class="form-text mb-3">{{ $space->used }} {{ $u->word('people') }} currently live here.</div>
        <button class="btn btn-brand save-button" type="submit"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Save changes</button>
    </form>
    <form method="POST" action="/spaces/{{ $space->id }}" class="delete-form" onsubmit="return confirm('Delete {{ e($space->name) }}?')">@csrf @method('DELETE')<button class="btn btn-outline-danger delete-button" type="submit"><i class="bi bi-trash3 me-1" aria-hidden="true"></i>Delete {{ strtolower($u->word('space')) }}</button></form>
</div>
@endsection
