@extends('layout')
@section('content')
<style>
    .assign-ui{--assign-brand:#0b6e6e;--assign-muted:#6b7c80;color:#10343a;padding-bottom:1rem}
    .assign-ui .back-link{display:inline-flex;align-items:center;gap:.4rem;min-height:42px;margin-bottom:.8rem;padding:0 .15rem;color:var(--assign-brand);font-size:.82rem;font-weight:750;text-decoration:none}
    .assign-ui .page-title{font-size:clamp(1.25rem,4vw,1.65rem);font-weight:800;letter-spacing:-.04em;line-height:1.16;margin:0;overflow-wrap:anywhere}
    .assign-ui .page-subtitle{color:var(--assign-muted);font-size:.82rem;margin:.35rem 0 1rem;overflow-wrap:anywhere}
    .assign-ui .free-note{display:inline-flex;align-items:center;gap:.4rem;margin:0 0 1rem;padding:.4rem .6rem;border-radius:999px;background:#e7f7ec;color:#167548;font-size:.72rem;font-weight:750;overflow-wrap:anywhere}
    .assign-ui .assign-card{padding:1rem;border:1px solid #e1ebeb;border-radius:16px;background:#fff;box-shadow:0 5px 16px #10343a0b}
    .assign-ui .field-label{display:block;color:#385258;font-size:.78rem;font-weight:700;margin-bottom:.32rem;overflow-wrap:anywhere}
    .assign-ui .form-control{width:100%;max-width:100%;min-width:0;min-height:50px;border-color:#d6e1e2;border-radius:11px;font-size:.9rem}
    .assign-ui .form-control[type=file]{height:auto;padding:.6rem;font-size:.75rem}
    .assign-ui .form-control:focus{border-color:#73aaa1;box-shadow:0 0 0 .2rem #0b6e6e18}
    .assign-ui .field-help{color:var(--assign-muted);font-size:.68rem;line-height:1.4;margin-top:.3rem;overflow-wrap:anywhere}
    .assign-ui .save-button{width:100%;min-height:48px;margin-top:.1rem;border-radius:11px;background:var(--assign-brand);border-color:var(--assign-brand);font-size:.83rem;font-weight:750;white-space:normal}
    @media(min-width:768px){.assign-ui .assign-card{max-width:680px;padding:1.2rem}.assign-ui .save-button{width:auto;min-width:200px}}
</style>
<div class="assign-ui">
    <a href="/rooms" class="back-link"><i class="bi bi-arrow-left" aria-hidden="true"></i>Back to {{ strtolower($u->word('spaces')) }}</a>
    <header><h1 class="page-title">Add {{ strtolower($u->word('person')) }} to {{ $space->name }}</h1><p class="page-subtitle">Enter the resident's details below.</p></header>
    <p class="free-note"><i class="bi bi-check-circle" aria-hidden="true"></i>{{ $free }} {{ $free == 1 ? 'place is' : 'places are' }} free in this {{ strtolower($u->word('space')) }}</p>
    <form method="POST" action="/rooms/{{ $space->id }}/assign" enctype="multipart/form-data" class="assign-card">@csrf
        <div class="mb-3"><label class="field-label" for="name">Full name</label><input id="name" class="form-control" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
        <div class="mb-3"><label class="field-label" for="phone">Mobile number</label><input id="phone" class="form-control" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="03xx xxxxxxx" value="{{ old('phone') }}" required></div>
        <div class="mb-3"><label class="field-label" for="cnic">CNIC number <span class="fw-normal text-secondary">(optional)</span></label><input id="cnic" class="form-control" name="cnic" inputmode="numeric" placeholder="xxxxx-xxxxxxx-x" value="{{ old('cnic') }}"></div>
        <div class="mb-3"><label class="field-label" for="photo">Resident photo <span class="fw-normal text-secondary">(optional)</span></label><input id="photo" class="form-control" type="file" name="photo" accept="image/*" capture="environment"><div class="field-help">Take a photo or choose one from your device.</div></div>
        <div class="mb-3"><label class="field-label" for="rent">Rent per month (Rs)</label><input id="rent" class="form-control" type="number" name="rent" min="0" value="{{ old('rent', $space->rent) }}" required></div>
        <div class="row g-2 mb-3"><div class="col-12 col-sm-6"><label class="field-label" for="joined_on">Joining date</label><input id="joined_on" class="form-control" type="date" name="joined_on" value="{{ old('joined_on', now()->toDateString()) }}" required></div>
        <div class="col-12 col-sm-6"><label class="field-label" for="due_day">Rent due day</label><input id="due_day" class="form-control" type="number" name="due_day" min="1" max="28" value="{{ old('due_day', 1) }}" required><div class="field-help">Choose a day from 1 to 28.</div></div></div>
        <button class="btn btn-brand save-button" type="submit"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Save {{ ucfirst($u->word('person')) }}</button>
    </form>
</div>
@endsection
