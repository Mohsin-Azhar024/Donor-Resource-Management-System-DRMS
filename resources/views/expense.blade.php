<x-layout title="Expenses" subtitle="What the money was spent on" active="expenses">
    <x-slot:actions>
        <x-export action="expense/export" :filters="['start_date', 'end_date']" />
        <a class="btn" href="/add_expense"><x-icon name="plus" />Add expense</a>
    </x-slot:actions>

    <x-filter kind="expenses" action="expense/filter" dates-required />

    <section class="card">
        <div class="card-head"><h2>All expenses</h2><p class="total">Total <b>Rs. <span id="total">{{ number_format((float) $total_expense) }}</span></b></p></div>
        <table class="data" data-order-col="5">
            <thead><tr><th>Expense</th><th class="num">Amount (Rs.)</th><th>Method</th><th>Bill no.</th><th>Spent by</th><th>Date</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr>
                        <td><span class="two">{{ $expense->expense_name }}<small>{{ $expense->expense_desc }}</small></span></td>
                        <td class="num" data-order="{{ (float) $expense->amount }}">{{ number_format((float) $expense->amount) }}</td>
                        <td><span class="two">{{ $expense->payment_type }}<small>{{ $expense->transaction_id }}</small></span></td>
                        <td>{{ $expense->bill_no ?: '–' }}</td>
                        <td>{{ $expense->expensed_by }}</td>
                        <td data-order="{{ $expense->added_on ? \Carbon\Carbon::parse($expense->added_on)->toDateTimeString() : '' }}">{{ $expense->added_on ? \Carbon\Carbon::parse($expense->added_on)->format('d M Y') : '–' }}</td>
                        <td class="acts">
                            <a class="act" href="{{ route('expense.edit', ['id' => $expense->id]) }}" title="Edit" aria-label="Edit {{ $expense->expense_name }}"><x-icon name="pencil" /></a>
                            <x-delete :url="route('expense.delete', ['id' => $expense->id])" :name="$expense->expense_name" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
