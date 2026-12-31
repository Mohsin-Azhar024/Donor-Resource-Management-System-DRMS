<x-layout title="Edit donor" :subtitle="$donnor->name" active="donors">
    <form class="card form" action="{{ route('donors.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $donnor->id }}">
        <div class="grid">
            <x-field name="donor_type" label="Donor type" :options="['permanent' => 'Permanent', 'temporary' => 'Temporary']" :value="$donnor->donnor_type" required hint="Permanent donors give every month, temporary donors give once." />
            <x-field name="sno" label="Donor ID" :value="$donnor->sno" placeholder="D-013" />
            <x-field name="name" label="Name" :value="$donnor->name" required autocomplete="off" />
            <x-field name="email" label="Email" type="email" :value="$donnor->email" hint="Payment confirmations go to this address." autocomplete="off" />
            <x-field name="address" label="Address" :value="$donnor->address" required autocomplete="off" />
            <x-field name="mobile" label="Mobile number" type="tel" :value="$donnor->mobile" required hint="10 to 15 digits, no spaces" inputmode="numeric" pattern="[0-9]{10,15}" autocomplete="off" />
            <x-field name="fixed_donation" label="Fixed monthly donation (Rs.)" type="number" :value="$donnor->fixed_donation" />
        </div>
        <x-form-actions label="Save changes" back="/donnors" />
    </form>
</x-layout>
