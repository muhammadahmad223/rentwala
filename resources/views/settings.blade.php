@extends('layout')
@section('content')
<style>
    .settings-ui{--settings-ink:#10343a;--settings-brand:#0b6e6e;--settings-muted:#6b7c80;--settings-line:#e4ecec;color:var(--settings-ink);padding-bottom:.5rem}
    .settings-ui .settings-head{margin-bottom:1rem}
    .settings-ui .settings-eyebrow{color:var(--settings-brand);font-size:.72rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase;margin-bottom:.2rem}
    .settings-ui .settings-title{font-size:clamp(1.3rem,4vw,1.75rem);font-weight:800;letter-spacing:-.045em;line-height:1.12;margin:0;overflow-wrap:anywhere}
    .settings-ui .settings-subtitle{color:var(--settings-muted);font-size:.82rem;margin:.3rem 0 0}
    .settings-ui .category-list{display:grid;gap:.55rem;margin-bottom:1.1rem}
    .settings-ui .category-link{display:flex;align-items:center;gap:.7rem;min-height:58px;padding:.7rem .8rem;border:1px solid var(--settings-line);border-radius:14px;background:#fff;color:var(--settings-ink);text-decoration:none;box-shadow:0 3px 12px #10343a08}
    .settings-ui .category-link:hover{border-color:#a5cbc3;background:#f9fcfb}
    .settings-ui .category-icon{width:37px;height:37px;display:grid;place-items:center;flex:none;border-radius:12px;background:#e7f3f1;color:var(--settings-brand);font-size:1.05rem}
    .settings-ui .category-copy{min-width:0;flex:1}
    .settings-ui .category-name{display:block;font-size:.82rem;font-weight:800;overflow-wrap:anywhere}
    .settings-ui .category-help{display:block;color:var(--settings-muted);font-size:.68rem;margin-top:.12rem;overflow-wrap:anywhere}
    .settings-ui .category-arrow{color:#8a9b9e;flex:none}
    .settings-ui .pwa-install-option{margin-top:.15rem}
    .settings-ui .pwa-install-button{width:100%;text-align:left;font:inherit;cursor:pointer}
    .settings-ui .pwa-install-button[hidden],.settings-ui .pwa-install-help[hidden]{display:none!important}
    .settings-ui .pwa-install-help{color:var(--settings-muted);font-size:.75rem;line-height:1.45;margin:.5rem .2rem 0}
    .settings-ui .settings-section{scroll-margin-top:1rem;margin-top:1.2rem}
    .settings-ui .section-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:.75rem;margin-bottom:.65rem}
    .settings-ui .section-title{font-size:1rem;font-weight:800;letter-spacing:-.025em;margin:0;overflow-wrap:anywhere}
    .settings-ui .section-help{color:var(--settings-muted);font-size:.72rem;margin:.2rem 0 0;overflow-wrap:anywhere}
    .settings-ui .section-count{flex:none;color:var(--settings-brand);background:#e7f3f1;border-radius:999px;padding:.3rem .55rem;font-size:.68rem;font-weight:750}
    @media(min-width:768px){
        .settings-ui .category-list{grid-template-columns:repeat(3,minmax(0,1fr))}
        .settings-ui .settings-card,.settings-ui .space-card,.settings-ui .add-space-card{padding:1rem}
    }
</style>

<div class="settings-ui">
    <header class="settings-head">
        <div class="settings-eyebrow">RentWala</div>
        <h1 class="settings-title">Settings</h1>
        <p class="settings-subtitle">Manage your profile, {{ strtolower($u->word('spaces')) }}, and payment records.</p>
    </header>

    <nav class="category-list" aria-label="Settings categories">
        <a class="category-link" href="/settings/personal"><span class="category-icon"><i class="bi bi-person-gear" aria-hidden="true"></i></span><span class="category-copy"><span class="category-name">Personal information</span><span class="category-help">Business name and logo</span></span><i class="bi bi-chevron-right category-arrow" aria-hidden="true"></i></a>
        <a class="category-link" href="/settings/spaces"><span class="category-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span><span class="category-copy"><span class="category-name">{{ ucfirst($u->word('spaces')) }}</span><span class="category-help">Add or update a {{ strtolower($u->word('space')) }}</span></span><i class="bi bi-chevron-right category-arrow" aria-hidden="true"></i></a>
        <a class="category-link" href="/payments"><span class="category-icon"><i class="bi bi-wallet2" aria-hidden="true"></i></span><span class="category-copy"><span class="category-name">Payment records</span><span class="category-help">Search, filter, and export payments</span></span><i class="bi bi-chevron-right category-arrow" aria-hidden="true"></i></a>
    </nav>

    <div class="pwa-install-option">
        <button class="category-link pwa-install-button" id="pwa-install-button" type="button" hidden aria-expanded="false">
            <span class="category-icon"><i class="bi bi-download" aria-hidden="true"></i></span>
            <span class="category-copy"><span class="category-name" data-pwa-install-label>Install RentWala</span><span class="category-help">Use RentWala from your home screen</span></span>
            <i class="bi bi-chevron-right category-arrow" aria-hidden="true"></i>
        </button>
        <p class="pwa-install-help" id="pwa-install-help" hidden>In Safari, tap Share, then choose “Add to Home Screen”.</p>
    </div>

</div>
@endsection
