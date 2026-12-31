<x-layout title="Payments" subtitle="All donations received, newest first" active="payments">
    <section class="card">
        <table class="data" data-order-col="2">
            <thead><tr><th>Donor</th><th>Email</th><th>Date</th><th class="num">Amount (Rs.)</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td><span class="person"><x-avatar :name="$payment->name ?? ''" />{{ $payment->name ?: 'No name' }}</span></td>
                        <td>{{ $payment->email ?: '–' }}</td>
                        <td data-order="{{ $payment->added_on ? \Carbon\Carbon::parse($payment->added_on)->toDateTimeString() : '' }}">{{ $payment->added_on ? \Carbon\Carbon::parse($payment->added_on)->format('d M Y') : '–' }}</td>
                        <td class="num" data-order="{{ (float) $payment->amount }}">{{ number_format((float) $payment->amount) }}</td>
                        <td class="acts"><x-delete :url="route('payment.delete', ['id' => $payment->id])" :name="'Payment of ' . ($payment->name ?? 'donor')" /></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
