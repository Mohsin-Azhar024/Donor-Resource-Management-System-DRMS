<x-layout :title="'Payments of ' . ($donor->name ?: 'donor')" :subtitle="$donor->email" active="donors">
    <form class="card form" action="{{ route('payment.create') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $donor->id }}">
        <h2>Add payment</h2>
        <div class="grid">
            <x-field name="amount" label="Amount (Rs.)" type="number" :value="$donor->fixed_donation" required />
            <x-field name="payment_type" label="Payment method" placeholder="Bank transfer" list="methods" required />
            <x-field name="received_by" label="Received by" :options="$staffs->pluck('name', 'name')" required />
            <x-field name="date" label="Payment date" type="date" :value="now()->toDateString()" required />
            <x-field name="transaction_id" label="Transaction ID" />
            <x-field name="invoice_id" label="Invoice ID" />
        </div>
        <x-methods />
        <x-form-actions label="Add payment" back="/donnors" />
    </form>

    <section class="card">
        <div class="card-head"><h2>Payment history</h2><p class="total">Total <b>Rs. {{ number_format((float) $payments->sum('amount')) }}</b></p></div>
        <table class="data" data-order-col="5">
            <thead><tr><th class="num">Amount (Rs.)</th><th>Method</th><th>Transaction ID</th><th>Invoice ID</th><th>Received by</th><th>Date</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td class="num" data-order="{{ (float) $payment->amount }}">{{ number_format((float) $payment->amount) }}</td>
                        <td>{{ $payment->payment_method ?: '–' }}</td>
                        <td>{{ $payment->transaction_id ?: '–' }}</td>
                        <td>{{ $payment->invoice_id ?: '–' }}</td>
                        <td>{{ $payment->received_by ?: '–' }}</td>
                        <td data-order="{{ $payment->added_on ? \Carbon\Carbon::parse($payment->added_on)->toDateTimeString() : '' }}">{{ $payment->added_on ? \Carbon\Carbon::parse($payment->added_on)->format('d M Y') : '–' }}</td>
                        <td class="acts">
                            <button type="button" class="act" title="Edit" aria-label="Edit payment" data-edit-payment="{{ json_encode(['id' => $payment->id, 'amount' => (float) $payment->amount, 'payment_type' => $payment->payment_method, 'transaction_id' => $payment->transaction_id, 'invoice_id' => $payment->invoice_id, 'received_by' => $payment->received_by]) }}"><x-icon name="pencil" /></button>
                            <x-delete :url="route('payment.delete', ['id' => $payment->id])" :name="'Payment of Rs. ' . number_format((float) $payment->amount)" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <dialog id="editPayment" class="dialog" aria-labelledby="editPaymentTitle">
        <form action="{{ route('payment.update') }}" method="POST">
            @csrf
            <input type="hidden" name="id">
            <h2 id="editPaymentTitle">Edit payment</h2>
            <p class="alert bad" role="alert" hidden></p>
            <div class="grid">
                <div class="field"><label for="e_amount">Amount (Rs.)</label><input id="e_amount" type="number" step="any" min="0" name="amount" required></div>
                <div class="field"><label for="e_type">Payment method</label><input id="e_type" name="payment_type" list="methods" required></div>
                <div class="field"><label for="e_tr">Transaction ID</label><input id="e_tr" name="transaction_id"></div>
                <div class="field"><label for="e_inv">Invoice ID</label><input id="e_inv" name="invoice_id"></div>
                <div class="field"><label for="e_by">Received by</label><select id="e_by" name="received_by" required><option value="">Please choose</option>@foreach ($staffs as $staff)<option value="{{ $staff->name }}">{{ $staff->name }}</option>@endforeach</select></div>
            </div>
            <div class="dialog-actions"><button type="button" class="btn ghost" data-close>Cancel</button><button type="submit" class="btn">Save changes</button></div>
        </form>
    </dialog>
</x-layout>
