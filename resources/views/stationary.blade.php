<x-layout :title="'Stationery for ' . $admission->name" active="admissions">
    <form class="card form" action="{{ route('stationary.create') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $admission->id }}">
        <h2>Add stationery</h2>
        <div class="grid">
            <x-field name="stationary_product" label="Product" placeholder="School bag" required />
            <x-field name="amount" label="Amount (Rs.)" type="number" required />
            <x-field name="date" label="Date" type="date" :value="now()->toDateString()" required />
            <x-field name="transaction_id" label="Transaction ID" type="number" hint="Numbers only" />
            <x-field name="invoice_id" label="Invoice ID" />
        </div>
        <x-form-actions label="Add stationery" back="/admission" />
    </form>

    <section class="card">
        <div class="card-head"><h2>Stationery history</h2><p class="total">Total <b>Rs. {{ number_format((float) $stationarys->sum('amount')) }}</b></p></div>
        <table class="data" data-order-col="4">
            <thead><tr><th>Product</th><th class="num">Amount (Rs.)</th><th>Transaction ID</th><th>Invoice ID</th><th>Date</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($stationarys as $stationary)
                    <tr>
                        <td>{{ $stationary->stationary_product }}</td>
                        <td class="num" data-order="{{ (float) $stationary->amount }}">{{ number_format((float) $stationary->amount) }}</td>
                        <td>{{ $stationary->transaction_id ?: '–' }}</td>
                        <td>{{ $stationary->invoice_id ?: '–' }}</td>
                        <td data-order="{{ $stationary->added_on ? \Carbon\Carbon::parse($stationary->added_on)->toDateTimeString() : '' }}">{{ $stationary->added_on ? \Carbon\Carbon::parse($stationary->added_on)->format('d M Y') : '–' }}</td>
                        <td class="acts"><x-delete :url="route('stationary.delete', ['id' => $stationary->id])" :name="$stationary->stationary_product" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
