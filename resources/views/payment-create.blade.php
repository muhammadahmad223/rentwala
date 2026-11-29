@extends('layout')
@section('content')
<style>
    .payment-create{--create-brand:#0b6e6e;--create-muted:#6b7c80;color:#10343a;padding-bottom:.5rem}
    .payment-create .back-link{display:inline-flex;align-items:center;gap:.4rem;min-height:40px;margin-bottom:.8rem;color:var(--create-brand);font-size:.8rem;font-weight:700;text-decoration:none}
    .payment-create .page-title{font-size:clamp(1.25rem,4vw,1.65rem);font-weight:800;letter-spacing:-.04em;line-height:1.15;margin:0;overflow-wrap:anywhere}
    .payment-create .page-subtitle{color:var(--create-muted);font-size:.78rem;margin:.3rem 0 1rem;overflow-wrap:anywhere}
    .payment-create .form-card{padding:1rem;border:1px solid #e1ebeb;border-radius:16px;background:#fff;box-shadow:0 5px 16px #10343a0b}
    .payment-create .form-label{display:block;color:#385258;font-size:.78rem;font-weight:700;margin-bottom:.3rem;overflow-wrap:anywhere}
    .payment-create .form-control,.payment-create .form-select{width:100%;max-width:100%;min-width:0;min-height:50px;border-color:#d6e1e2;border-radius:11px;font-size:.88rem}
    .payment-create .form-control:focus,.payment-create .form-select:focus{border-color:#73aaa1;box-shadow:0 0 0 .2rem #0b6e6e18}
    .payment-create .save-button{width:100%;min-height:48px;border-radius:11px;background:var(--create-brand);border-color:var(--create-brand);font-size:.82rem;font-weight:750;white-space:normal}
    @media(min-width:768px){.payment-create .form-card{max-width:640px;padding:1.2rem}.payment-create .save-button{width:auto;min-width:200px}}
</style>
<div class="payment-create">
    <a class="back-link" href="/payments"><i class="bi bi-arrow-left" aria-hidden="true"></i>Payment history</a>
    <header><h1 class="page-title">Record a payment</h1><p class="page-subtitle">Save rent received from a {{ strtolower(auth()->user()->word('person')) }}.</p></header>
    <form method="POST" action="/payments" class="form-card">@csrf
        <label class="form-label" for="occupant_id">Who paid?</label>
        <select id="occupant_id" name="occupant_id" class="form-select mb-3" required onchange="var o=this.selectedOptions[0];document.getElementById('amt').value=o.dataset.owes||''">
            <option value="">Choose a name</option>
            @foreach($people as $p)<option value="{{ $p->id }}" data-owes="{{ $p->owes }}" @selected($pick && $pick->id==$p->id)>{{ $p->name }} - {{ $p->space->name }} (owes Rs {{ number_format($p->owes) }})</option>@endforeach
        </select>
        <label class="form-label" for="amt">Amount received (Rs)</label><input id="amt" class="form-control mb-3" type="number" name="amount" min="1" value="{{ old('amount', $pick?->owes) }}" required>
        <label class="form-label" for="for_month">Rent for month</label><input id="for_month" class="form-control mb-3" type="month" name="for_month" value="{{ old('for_month', now()->format('Y-m')) }}" required>
        <label class="form-label" for="paid_on">Date received</label><input id="paid_on" class="form-control mb-3" type="date" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}" required>
        <label class="form-label" for="method">How did they pay?</label>
        <select id="method" name="method" class="form-select mb-3"><option value="cash">Cash</option><option value="jazzcash">JazzCash</option><option value="easypaisa">Easypaisa</option><option value="bank">Bank</option></select>
        <button class="btn btn-brand save-button" type="submit"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Save payment</button>
    </form>
</div>
@endsection
