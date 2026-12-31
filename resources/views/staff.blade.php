@php
    $received = $payments->pluck('total_amount_received', 'name');
    $spent = $expenses->pluck('total_amount_expensed', 'name');
@endphp
<x-layout title="Staff" subtitle="Donations received and money spent per person" active="staff">
    <x-slot:actions>
        <x-export action="staff/export" :filters="['start_date', 'end_date']" />
        <a class="btn" href="/add_staff"><x-icon name="plus" />Add staff</a>
    </x-slot:actions>

    <x-filter kind="staff" action="staff/filter" dates-required />

    <section class="card">
        <table class="data" data-order-col="0" data-order-dir="asc">
            <thead><tr><th>Name</th><th>Mobile</th><th class="num">Received (Rs.)</th><th class="num">Spent (Rs.)</th><th class="num">Balance (Rs.)</th><th>Added</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($staffs as $staff)
                    @php $in = (float) ($received[$staff->name] ?? 0); $out = (float) ($spent[$staff->name] ?? 0); @endphp
                    <tr>
                        <td data-order="{{ $staff->name }}"><span class="person"><x-avatar :name="$staff->name" /><span>{{ $staff->name }}<small>{{ $staff->email }}</small></span></span></td>
                        <td>{{ $staff->mobile }}</td>
                        <td class="num" data-order="{{ (float) $in }}">{{ number_format((float) $in) }}</td>
                        <td class="num" data-order="{{ (float) $out }}">{{ number_format((float) $out) }}</td>
                        <td class="num" data-order="{{ $in - $out }}"><b @class(['neg' => $in < $out])>{{ number_format($in - $out) }}</b></td>
                        <td data-order="{{ $staff->added_on ? \Carbon\Carbon::parse($staff->added_on)->toDateTimeString() : '' }}">{{ $staff->added_on ? \Carbon\Carbon::parse($staff->added_on)->format('d M Y') : '–' }}</td>
                        <td class="acts">
                            <a class="act" href="{{ route('staff.details', ['id' => $staff->id]) }}" title="Details" aria-label="Details of {{ $staff->name }}"><x-icon name="eye" /></a>
                            <a class="act" href="{{ route('staff.edit', ['id' => $staff->id]) }}" title="Edit" aria-label="Edit {{ $staff->name }}"><x-icon name="pencil" /></a>
                            <x-delete :url="route('staff.delete', ['id' => $staff->id])" :name="$staff->name" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
