<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RentWala payment history</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;padding:28px;color:#18363a;font:14px/1.45 Arial,sans-serif}
        .report{max-width:1000px;margin:0 auto}
        .toolbar{display:flex;justify-content:space-between;gap:12px;margin-bottom:20px}
        .toolbar a,.toolbar button{display:inline-block;padding:9px 13px;border:1px solid #cbd8d9;border-radius:7px;background:#fff;color:#10343a;text-decoration:none;font:inherit;cursor:pointer}
        .brand{display:flex;align-items:center;gap:12px;padding-bottom:16px;border-bottom:2px solid #0b6e6e}
        .logo{width:48px;height:48px;border:1px solid #d7e5e2;border-radius:10px;object-fit:cover}
        .logo-fallback{width:48px;height:48px;display:grid;place-items:center;border-radius:10px;background:#e7f3f1;color:#0b6e6e;font-size:24px}
        h1{margin:0;font-size:22px;overflow-wrap:anywhere}
        .meta{margin:3px 0 0;color:#65787a;font-size:12px}
        h2{margin:20px 0 8px;font-size:16px}
        table{width:100%;border-collapse:collapse;table-layout:fixed}
        th,td{padding:8px 7px;border-bottom:1px solid #dfe8e8;text-align:left;vertical-align:top;overflow-wrap:anywhere}
        th{background:#eef6f4;color:#315257;font-size:11px;text-transform:uppercase;letter-spacing:.04em}
        td{font-size:12px}
        .amount{text-align:right;white-space:nowrap}
        .footer{margin-top:14px;color:#65787a;font-size:10px}
        @media print{body{padding:0}.toolbar{display:none}.report{max-width:none}.brand{break-inside:avoid}tr{break-inside:avoid}}
    </style>
</head>
<body>
<main class="report">
    <div class="toolbar"><a href="/payments">← Back to payments</a><button type="button" onclick="window.print()">Print / Save as PDF</button></div>
    <header class="brand">
        @if(auth()->user()->logo_path)<img class="logo" src="{{ asset('storage/'.auth()->user()->logo_path) }}" alt="">@else<span class="logo-fallback">⌂</span>@endif
        <div><h1>{{ auth()->user()->business_name ?: 'RentWala' }}</h1><p class="meta">Payment history · Generated {{ now()->format('d M Y, h:i A') }}</p></div>
    </header>
    <h2>Payment records ({{ $payments->count() }})</h2>
    @if(($filters['from'] ?? null) || ($filters['to'] ?? null))<p class="meta">Date range: {{ $filters['from'] ?? 'Any time' }} — {{ $filters['to'] ?? 'Any time' }}</p>@endif
    @if($filters['search'] ?? null)<p class="meta">Search: {{ $filters['search'] }}</p>@endif
    <table>
        <thead><tr><th>Resident</th><th>Phone</th><th>Room / space</th><th>Rent month</th><th>Received on</th><th class="amount">Amount (Rs)</th><th>Method</th></tr></thead>
        <tbody>
            @forelse($payments as $payment)
                <tr><td>{{ $payment->occupant->name }}</td><td>{{ $payment->occupant->phone }}</td><td>{{ $payment->occupant->space->name }}</td><td>{{ $payment->for_month->format('M Y') }}</td><td>{{ $payment->paid_on->format('d M Y') }}</td><td class="amount">{{ number_format($payment->amount) }}</td><td>{{ ucfirst($payment->method) }}</td></tr>
            @empty
                <tr><td colspan="7">No payments match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="footer">RentWala payment report</p>
</main>
</body>
</html>
