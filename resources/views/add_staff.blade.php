<x-layout title="Add staff" active="staff">
    <form class="card form" action="{{ route('staff.store') }}" method="POST">
        @csrf
        <div class="grid">
            <x-field name="name" label="Name" required autocomplete="off" />
            <x-field name="email" label="Email" type="email" autocomplete="off" />
            <x-field name="mobile" label="Mobile number" type="tel" required hint="10 to 15 digits, no spaces" inputmode="numeric" pattern="[0-9]{10,15}" autocomplete="off" />
        </div>
        <x-form-actions label="Save staff member" back="/staff" />
    </form>
</x-layout>
