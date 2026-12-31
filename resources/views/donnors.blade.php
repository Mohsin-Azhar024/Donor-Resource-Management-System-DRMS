<x-layout title="Donors" subtitle="Everyone who supports your work" active="donors">
    <x-slot:actions>
        <x-export action="donnor/export" :filters="['start_date', 'end_date', 'donnor_type']" />
        <a class="btn" href="/add_donnor"><x-icon name="plus" />Add donor</a>
    </x-slot:actions>

    <x-filter kind="donors" action="donnor/filter">
        <div class="field"><label for="donnor_type">Type</label>
            <select id="donnor_type" name="donnor_type"><option value="">All</option><option value="permanent">Permanent</option><option value="temporary">Temporary</option></select>
        </div>
    </x-filter>

    <section class="card">
        <div class="card-head"><h2>All donors</h2><p class="total">Total donations <b>Rs. <span id="total">{{ number_format((float) $totalDonations) }}</span></b></p></div>
        <table class="data" data-order-col="6">
            <thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Mobile</th><th class="num">Monthly (Rs.)</th><th class="num">Total (Rs.)</th><th>Last payment</th><th>Added</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($donnors as $donnor)
                    <tr>
                        <td>{{ $donnor->sno ?: '–' }}</td>
                        <td><span class="person"><x-avatar :name="$donnor->name ?? ''" /><span>{{ $donnor->name ?: 'No name' }}<small>{{ $donnor->address }}</small></span></span></td>
                        <td><span class="tag {{ $donnor->donnor_type }}">{{ ucfirst($donnor->donnor_type) }}</span></td>
                        <td>{{ $donnor->mobile ?: '–' }}</td>
                        <td class="num" data-order="{{ (float) $donnor->fixed_donation }}">{{ $donnor->fixed_donation ? number_format((float) $donnor->fixed_donation) : '–' }}</td>
                        <td class="num" data-order="{{ (float) $donnor->total_amount }}">{{ number_format((float) $donnor->total_amount) }}</td>
                        <td data-order="{{ $donnor->last_payment_date ? \Carbon\Carbon::parse($donnor->last_payment_date)->toDateTimeString() : '' }}">{{ $donnor->last_payment_date ? \Carbon\Carbon::parse($donnor->last_payment_date)->format('d M Y') : '–' }}</td>
                        <td data-order="{{ $donnor->added_on ? \Carbon\Carbon::parse($donnor->added_on)->toDateTimeString() : '' }}">{{ $donnor->added_on ? \Carbon\Carbon::parse($donnor->added_on)->format('d M Y') : '–' }}</td>
                        <td class="acts">
                            <a class="act" href="{{ route('payments.show', ['id' => $donnor->id]) }}" title="Payments" aria-label="Payments of {{ $donnor->name }}"><x-icon name="wallet" /></a>
                            <a class="act" href="{{ route('donnors.edit', ['id' => $donnor->id]) }}" title="Edit" aria-label="Edit {{ $donnor->name }}"><x-icon name="pencil" /></a>
                            <x-delete :url="route('donnors.delete', ['id' => $donnor->id])" :name="$donnor->name ?? 'Donor'" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
