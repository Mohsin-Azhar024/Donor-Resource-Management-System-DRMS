<x-layout :title="$staff->name" :subtitle="collect([$staff->email, $staff->mobile])->filter()->implode(' · ')" active="staff">
    <x-slot:actions>
        <a class="btn ghost" href="/staff"><x-icon name="arrow-left" />All staff</a>
        <a class="btn" href="{{ route('staff.edit', ['id' => $staff->id]) }}"><x-icon name="pencil" />Edit</a>
    </x-slot:actions>

    <section class="kpis three" aria-label="Key numbers">
        <div class="kpi"><span>Received</span><b><i>Rs.</i> {{ number_format((float) $total_donations) }}</b><small>{{ $donations->count() }} donations</small></div>
        <div class="kpi"><span>Spent</span><b><i>Rs.</i> {{ number_format((float) $expenses->sum('amount')) }}</b><small>{{ $expenses->count() }} expenses</small></div>
        <div class="kpi strong"><span>Balance</span><b><i>Rs.</i> {{ number_format((float) $total_donations - (float) $expenses->sum('amount')) }}</b><small>since {{ $staff->added_on ? \Carbon\Carbon::parse($staff->added_on)->format('d M Y') : 'the start' }}</small></div>
    </section>

    <section class="card">
        <div class="card-head"><h2>Donations received</h2></div>
        <table class="data" data-order-col="4">
            <thead><tr><th>Donor</th><th class="num">Amount (Rs.)</th><th>Method</th><th>Transaction ID</th><th>Date</th></tr></thead>
            <tbody>
                @foreach ($donations as $donation)
                    <tr><td>{{ $donation->donor_name }}</td><td class="num" data-order="{{ (float) $donation->amount }}">{{ number_format((float) $donation->amount) }}</td><td>{{ $donation->payment_method ?: '–' }}</td><td>{{ $donation->transaction_id ?: '–' }}</td><td data-order="{{ $donation->added_on ? \Carbon\Carbon::parse($donation->added_on)->toDateTimeString() : '' }}">{{ $donation->added_on ? \Carbon\Carbon::parse($donation->added_on)->format('d M Y') : '–' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="card">
        <div class="card-head"><h2>Expenses made</h2></div>
        <table class="data" data-order-col="5">
            <thead><tr><th>Expense</th><th class="num">Amount (Rs.)</th><th>Method</th><th>Transaction ID</th><th>Bill no.</th><th>Date</th></tr></thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr><td><span class="two">{{ $expense->expense_name }}<small>{{ $expense->expense_desc }}</small></span></td><td class="num" data-order="{{ (float) $expense->amount }}">{{ number_format((float) $expense->amount) }}</td><td>{{ $expense->payment_type }}</td><td>{{ $expense->transaction_id ?: '–' }}</td><td>{{ $expense->bill_no ?: '–' }}</td><td data-order="{{ $expense->added_on ? \Carbon\Carbon::parse($expense->added_on)->toDateTimeString() : '' }}">{{ $expense->added_on ? \Carbon\Carbon::parse($expense->added_on)->format('d M Y') : '–' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
