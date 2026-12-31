@php
    $max = max(1, $data['monthly']->max('donations'), $data['monthly']->max('expenses'));
    $steps = [1, 2, 2.5, 5, 10];
    $power = 10 ** floor(log10($max / 4));
    $step = collect($steps)->map(fn ($s) => $s * $power)->first(fn ($s) => $s * 4 >= $max, 10 * $power);
    $top = $step * 4;
@endphp
<x-layout title="Dashboard" subtitle="Your organization at a glance, {{ now()->format('F Y') }}" active="dashboard">
    <x-slot:actions>
        <a class="btn ghost" href="/add_admission"><x-icon name="plus" />Admission</a>
        <a class="btn" href="/add_donnor"><x-icon name="plus" />Donor</a>
    </x-slot:actions>

    <section class="kpis" aria-label="Key numbers">
        <a class="kpi" href="/donnors"><span>Donors</span><b>{{ number_format($data['totalDonors']) }}</b><small>registered in total</small></a>
        <a class="kpi" href="/admission"><span>Students</span><b>{{ number_format($data['totalStudents']) }}</b><small>supported in total</small></a>
        <a class="kpi" href="/payments"><span>Payments</span><b>{{ number_format($data['totalPaymentsThisMonth']) }}</b><small>received this month</small></a>
        <a class="kpi strong" href="/payments"><span>Donations</span><b><i>Rs.</i> {{ number_format((float) $data['totalAmountReceived']) }}</b><small>received this month</small></a>
    </section>

    <section class="card" aria-labelledby="chartTitle">
        <div class="card-head">
            <h2 id="chartTitle">Donations and expenses, last six months</h2>
            <ul class="legend"><li><i class="s1"></i>Donations</li><li><i class="s2"></i>Expenses</li></ul>
        </div>
        <div class="chart" aria-hidden="true">
            <div class="axis">
                @foreach (range(4, 0) as $line)<span>{{ $line === 0 ? '0' : rtrim(rtrim(number_format($step * $line / 1000, 1), '0'), '.') . 'k' }}</span>@endforeach
            </div>
            <div class="plot">
                @foreach ($data['monthly'] as $month)
                    <div class="group" tabindex="0">
                        <div class="bars">
                            <span class="s1" style="height: {{ round($month['donations'] / $top * 100, 2) }}%"></span>
                            <span class="s2" style="height: {{ round($month['expenses'] / $top * 100, 2) }}%"></span>
                        </div>
                        <em>{{ strtok($month['label'], ' ') }}</em>
                        <div class="tip"><b>{{ $month['label'] }}</b><span><i class="s1"></i>Rs. {{ number_format($month['donations']) }}</span><span><i class="s2"></i>Rs. {{ number_format($month['expenses']) }}</span></div>
                    </div>
                @endforeach
            </div>
        </div>
        <details class="as-table">
            <summary>Show as table (Rs.)</summary>
            <table class="plain">
                <thead><tr><th>Month</th><th class="num">Donations</th><th class="num">Expenses</th></tr></thead>
                <tbody>@foreach ($data['monthly'] as $month)<tr><td>{{ $month['label'] }}</td><td class="num">{{ number_format($month['donations']) }}</td><td class="num">{{ number_format($month['expenses']) }}</td></tr>@endforeach</tbody>
            </table>
        </details>
    </section>

    <section class="card">
        <div class="card-head"><h2>Recent donations</h2><a href="/donnors">View all donors</a></div>
        <table class="plain stack">
            <thead><tr><th>Donor</th><th>Email</th><th>Date</th><th class="num">Amount (Rs.)</th></tr></thead>
            <tbody>
                @forelse ($data['topRecentPayments'] as $payment)
                    <tr>
                        <td data-label="Donor"><span class="person"><x-avatar :name="$payment->name ?? ''" />{{ $payment->name }}</span></td>
                        <td data-label="Email">{{ $payment->email ?: '–' }}</td>
                        <td data-label="Date">{{ \Carbon\Carbon::parse($payment->added_on)->format('d M Y') }}</td>
                        <td data-label="Amount (Rs.)" class="num">{{ number_format((float) $payment->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">No donations yet. Add a donor to record the first one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layout>
