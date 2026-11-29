@extends('layout')
@section('content')
<style>
    .payments-ui{--pay-ink:#10343a;--pay-brand:#0b6e6e;--pay-muted:#6b7c80;--pay-line:#e4ecec;color:var(--pay-ink);padding-bottom:.25rem}
    .payments-ui .payments-head{margin-bottom:1rem}
    .payments-ui .payments-eyebrow{color:var(--pay-brand);font-size:.72rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase;margin-bottom:.2rem}
    .payments-ui .payments-title{font-size:clamp(1.3rem,4vw,1.75rem);font-weight:800;letter-spacing:-.045em;line-height:1.12;margin:0;overflow-wrap:anywhere}
    .payments-ui .payments-subtitle{color:var(--pay-muted);font-size:.82rem;margin:.3rem 0 0}
    .payments-ui .history-panel{overflow:hidden;border:1px solid var(--pay-line);border-radius:17px;background:#fff;box-shadow:0 5px 16px #10343a0b}
    .payments-ui .history-heading{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.9rem 1rem;border-bottom:1px solid var(--pay-line)}
    .payments-ui .history-title{font-size:.96rem;font-weight:800;margin:0}
    .payments-ui .history-count{flex:none;color:var(--pay-brand);background:#e7f3f1;border-radius:999px;padding:.28rem .55rem;font-size:.68rem;font-weight:750;overflow-wrap:anywhere}
    .payments-ui .history-tools{padding:.8rem .9rem;border-bottom:1px solid var(--pay-line);background:#fbfdfd}
    .payments-ui .filter-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:.5rem}
    .payments-ui .filter-grid .search-field{grid-column:1 / -1}
    .payments-ui .filter-grid .form-control{min-height:42px;border-color:#d6e1e2;border-radius:10px;font-size:.76rem;max-width:100%}
    .payments-ui .filter-label{display:block;color:var(--pay-muted);font-size:.65rem;font-weight:700;margin:0 0 .2rem}
    .payments-ui .filter-actions,.payments-ui .export-actions{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.55rem}
    .payments-ui .filter-actions .btn,.payments-ui .export-actions .btn{min-height:37px;padding:.35rem .55rem;border-radius:9px;font-size:.68rem;font-weight:700;white-space:normal;overflow-wrap:anywhere}
    .payments-ui .export-actions{padding-top:.55rem;border-top:1px solid #eaf0f0}
    .payments-ui .record-payment-link{display:flex;align-items:center;justify-content:center;gap:.45rem;min-height:42px;margin:0 0 .8rem;padding:.55rem .8rem;border-radius:11px;background:var(--pay-brand);color:#fff;text-decoration:none;font-size:.78rem;font-weight:750;overflow-wrap:anywhere}
    .payments-ui .record-payment-link:hover{background:#09595a;color:#fff}
    .payments-ui .payment-history{padding:0 .9rem}
    .payments-ui .history-row{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(70px,.7fr) minmax(90px,.8fr);align-items:center;gap:.65rem;padding:.75rem .1rem;border-bottom:1px solid #edf1f1}
    .payments-ui .history-row:last-child{border-bottom:0}
    .payments-ui .history-person{min-width:0;font-size:.78rem;font-weight:750;overflow-wrap:anywhere}
    .payments-ui .history-space{display:block;color:var(--pay-muted);font-size:.69rem;font-weight:500;margin-top:.15rem;overflow-wrap:anywhere}
    .payments-ui .history-month{color:#50686c;font-size:.72rem;overflow-wrap:anywhere}
    .payments-ui .history-amount{color:#08755d;font-size:.79rem;font-weight:800;overflow-wrap:anywhere}
    .payments-ui .history-method{display:block;color:var(--pay-muted);font-size:.67rem;font-weight:600;margin-top:.12rem}
    .payments-ui .history-empty{padding:1.1rem .2rem;color:var(--pay-muted);font-size:.8rem}
    .payments-ui .history-pagination{padding:.2rem .9rem .8rem;overflow-x:auto}
    .payments-ui .history-pagination .pagination{flex-wrap:wrap;margin:0;gap:.15rem}
    .payments-ui .history-pagination .page-link{border-radius:8px;font-size:.68rem;padding:.35rem .55rem;color:var(--pay-brand)}
    @media(max-width:430px){
        .payments-ui .history-row{grid-template-columns:minmax(0,1fr) auto;gap:.3rem .65rem}
        .payments-ui .history-month{grid-column:1;grid-row:2}
        .payments-ui .history-amount{grid-column:2;grid-row:1 / span 2;text-align:right}
    }
    @media(min-width:768px){
        .payments-ui .payment-history{padding:0 1rem}
    }
</style>

<div class="payments-ui">
    <header class="payments-head">
        <div class="payments-eyebrow">RentWala</div>
        <h1 class="payments-title">Payments</h1>
        <p class="payments-subtitle">Search, review, and export your payment history.</p>
    </header>

    <a class="record-payment-link" href="{{ route('payments.create') }}"><i class="bi bi-plus-circle" aria-hidden="true"></i>Record a payment</a>

    <section class="history-panel" aria-labelledby="history-title">
        <div class="history-heading"><h2 class="history-title" id="history-title">Payment history</h2><span class="history-count">{{ $history->total() }} records</span></div>
        <div class="history-tools">
            <form method="GET" action="/payments" class="filter-grid">
                <div class="search-field"><label class="filter-label" for="payment-search">Search</label><input id="payment-search" class="form-control" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Resident, phone, room, or method"></div>
                <div><label class="filter-label" for="payment-from">From</label><input id="payment-from" class="form-control" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></div>
                <div><label class="filter-label" for="payment-to">To</label><input id="payment-to" class="form-control" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></div>
                <div class="filter-actions search-field"><button class="btn btn-brand" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i>Apply filters</button><a class="btn btn-outline-secondary" href="/payments">Clear</a></div>
            </form>
            <div class="export-actions">
                <a class="btn btn-outline-success" href="{{ route('payments.export.excel', request()->only(['search', 'from', 'to'])) }}"><i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>Excel CSV</a>
                <a class="btn btn-outline-danger" href="{{ route('payments.export.pdf', request()->only(['search', 'from', 'to'])) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>Save as PDF</a>
            </div>
        </div>
        <div class="payment-history">
            @forelse($history as $h)
                <article class="history-row">
                    <div class="history-person">{{ $h->occupant->name }}<span class="history-space">{{ $h->occupant->space->name }} · {{ $h->occupant->phone }}</span></div>
                    <div class="history-month">{{ $h->for_month->format('M Y') }}</div>
                    <div class="history-amount">Rs {{ number_format($h->amount) }}<span class="history-method">{{ ucfirst($h->method) }}</span></div>
                </article>
            @empty
                <div class="history-empty">No payments match these filters.</div>
            @endforelse
        </div>
        @if($history->hasPages())<div class="history-pagination">{{ $history->links('pagination::bootstrap-5') }}</div>@endif
    </section>
</div>
@endsection
