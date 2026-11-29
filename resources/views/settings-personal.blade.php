@extends('layout')
@section('content')
<style>
    .personal-ui{--personal-brand:#0b6e6e;--personal-ink:#10343a;--personal-muted:#6b7c80;color:var(--personal-ink);padding-bottom:.5rem}
    .personal-ui .back-link{display:inline-flex;align-items:center;gap:.4rem;min-height:40px;margin-bottom:.8rem;color:var(--personal-brand);font-size:.8rem;font-weight:700;text-decoration:none}
    .personal-ui .page-title{font-size:clamp(1.25rem,4vw,1.65rem);font-weight:800;letter-spacing:-.04em;line-height:1.15;margin:0;overflow-wrap:anywhere}
    .personal-ui .page-subtitle{color:var(--personal-muted);font-size:.8rem;margin:.3rem 0 1rem;overflow-wrap:anywhere}
    .personal-ui .personal-card{padding:1rem;border:1px solid #e4ecec;border-radius:16px;background:#fff;box-shadow:0 5px 16px #10343a0b}
    .personal-ui .logo-preview{width:66px;height:66px;display:grid;place-items:center;flex:none;overflow:hidden;border:1px solid #d8e7e4;border-radius:18px;background:#e7f3f1;color:var(--personal-brand);font-size:1.6rem}
    .personal-ui .logo-preview img{width:100%;height:100%;object-fit:cover}
    .personal-ui .preview-name{font-size:.92rem;font-weight:800;overflow-wrap:anywhere}
    .personal-ui .preview-copy{min-width:0}
    .personal-ui .preview-kind{color:var(--personal-muted);font-size:.72rem;margin-top:.18rem}
    .personal-ui .form-label{display:block;color:#385258;font-size:.78rem;font-weight:700;margin-bottom:.32rem;overflow-wrap:anywhere}
    .personal-ui .form-control{width:100%;max-width:100%;min-width:0;min-height:50px;border-color:#d6e1e2;border-radius:11px;font-size:.9rem}
    .personal-ui .form-control[type=file]{height:auto;padding:.6rem;font-size:.76rem}
    .personal-ui .form-control:focus{border-color:#73aaa1;box-shadow:0 0 0 .2rem #0b6e6e18}
    .personal-ui .help-text{color:var(--personal-muted);font-size:.69rem;line-height:1.45;margin:.35rem 0 .9rem;overflow-wrap:anywhere}
    .personal-ui .save-button{width:100%;min-height:48px;border-radius:11px;background:var(--personal-brand);border-color:var(--personal-brand);font-size:.82rem;font-weight:750;white-space:normal}
    @media(min-width:768px){.personal-ui .personal-card{max-width:640px;padding:1.25rem}.personal-ui .save-button{width:auto;min-width:190px}}
</style>
<div class="personal-ui">
    <a class="back-link" href="/settings"><i class="bi bi-arrow-left" aria-hidden="true"></i>Settings</a>
    <header><h1 class="page-title">Personal information</h1><p class="page-subtitle">Change the name and logo people see in RentWala.</p></header>
    <form method="POST" action="/settings" enctype="multipart/form-data" class="personal-card">@csrf
        <div class="d-flex align-items-center gap-3 mb-4">
            <span class="logo-preview">@if($u->logo_path)<img src="{{ asset('storage/'.$u->logo_path) }}" alt="Current business logo">@else<i class="bi bi-buildings" aria-hidden="true"></i>@endif</span>
            <span class="preview-copy"><span class="preview-name d-block">{{ $u->business_name ?: 'Your business' }}</span><span class="preview-kind d-block">{{ ucfirst($u->business_type ?? 'property') }}</span></span>
        </div>
        <div class="mb-3"><label class="form-label" for="business_name">{{ $u->business_type == 'hostel' ? 'Hostel name' : 'Property name' }}</label><input id="business_name" class="form-control" name="business_name" value="{{ old('business_name', $u->business_name) }}" maxlength="80" required></div>
        <div class="mb-3"><label class="form-label" for="logo">Business logo</label><input id="logo" class="form-control" type="file" name="logo" accept="image/png,image/jpeg,image/webp"><p class="help-text">Optional. JPG, PNG, or WebP, up to 2 MB. Without a logo, the app shows a building icon.</p></div>
        <button class="btn btn-brand save-button" type="submit"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Save personal information</button>
    </form>
</div>
@endsection
