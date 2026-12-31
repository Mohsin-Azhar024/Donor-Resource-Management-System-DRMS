<x-layout title="Add expense" active="expenses">
    <form class="card form" action="{{ route('expense.store') }}" method="POST">
        @csrf
        <div class="grid">
            <x-field name="expense_name" label="Expense" required />
            <x-field name="amount" label="Amount (Rs.)" type="number" required />
            <x-field name="payment_type" label="Payment method" list="methods" required />
            <x-field name="expensed_by" label="Spent by" :options="$staffs->pluck('name', 'name')" required />
            <x-field name="expense_date" label="Date" type="date" :value="now()->toDateString()" required />
            <x-field name="transaction_id" label="Transaction ID" />
            <x-field name="bill_no" label="Bill number" />
            <x-field name="expense_desc" label="Description" type="textarea" wide />
        </div>
        <x-methods />
        <x-form-actions label="Save expense" back="/expence" />
    </form>
</x-layout>
