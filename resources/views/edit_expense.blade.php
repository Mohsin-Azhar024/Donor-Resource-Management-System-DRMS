<x-layout title="Edit expense" :subtitle="$expense->expense_name" active="expenses">
    <form class="card form" action="{{ route('expense.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $expense->id }}">
        <div class="grid">
            <x-field name="expense_name" label="Expense" :value="$expense->expense_name" required />
            <x-field name="amount" label="Amount (Rs.)" type="number" :value="$expense->amount" required />
            <x-field name="payment_type" label="Payment method" :value="$expense->payment_type" list="methods" required />
            <x-field name="expensed_by" label="Spent by" :options="$staffs->pluck('name', 'name')" :value="$expense->expensed_by" required />
            <x-field name="transaction_id" label="Transaction ID" :value="$expense->transaction_id" />
            <x-field name="bill_no" label="Bill number" :value="$expense->bill_no" />
            <x-field name="expense_desc" label="Description" type="textarea" :value="$expense->expense_desc" wide />
        </div>
        <x-methods />
        <x-form-actions label="Save changes" back="/expence" />
    </form>
</x-layout>
