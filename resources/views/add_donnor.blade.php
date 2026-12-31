<x-layout title="Add donor" active="donors">
    <form class="card form" action="{{ route('donors.store') }}" method="POST">
        @csrf
        <fieldset><legend>Donor</legend><div class="grid">
            <x-field name="donor_type" label="Donor type" :options="['permanent' => 'Permanent', 'temporary' => 'Temporary']" required hint="Permanent donors give every month, temporary donors give once." />
            <x-field name="sno" label="Donor ID" placeholder="D-013" />
            <x-field name="name" label="Name" autocomplete="off" />
            <x-field name="email" label="Email" type="email" hint="Payment confirmations go to this address." autocomplete="off" />
            <x-field name="address" label="Address" autocomplete="off" />
            <x-field name="mobile" label="Mobile number" type="tel" hint="10 to 15 digits, no spaces" inputmode="numeric" pattern="[0-9]{10,15}" autocomplete="off" />
            <x-field name="fixed_donation" label="Fixed monthly donation (Rs.)" type="number" />
            <x-field name="date" label="Date" type="date" :value="now()->toDateString()" required />
        </div></fieldset>
        <fieldset id="firstPayment" hidden><legend>Payment</legend><div class="grid">
            <x-field name="payment_amount" label="Amount (Rs.)" type="number" data-needed />
            <x-field name="payment_type" label="Payment method" placeholder="Bank transfer" list="methods" data-needed />
            <x-field name="transaction_id" label="Transaction ID" />
            <x-field name="invoice_id" label="Invoice ID" />
            <x-field name="received_by" label="Received by" :options="$staffs->pluck('name', 'name')" data-needed />
        </div></fieldset>
        <x-methods />
        <x-form-actions label="Save donor" back="/donnors" />
    </form>
</x-layout>
