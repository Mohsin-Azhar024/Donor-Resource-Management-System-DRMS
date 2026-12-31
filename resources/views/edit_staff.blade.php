<x-layout title="Edit staff" :subtitle="$staff->name" active="staff">
    <form class="card form" action="{{ route('staff.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $staff->id }}">
        <div class="grid">
            <x-field name="name" label="Name" :value="$staff->name" required autocomplete="off" />
            <x-field name="email" label="Email" type="email" :value="$staff->email" autocomplete="off" />
            <x-field name="mobile" label="Mobile number" type="tel" :value="$staff->mobile" required hint="10 to 15 digits, no spaces" inputmode="numeric" pattern="[0-9]{10,15}" autocomplete="off" />
        </div>
        <x-form-actions label="Save changes" back="/staff" />
    </form>
</x-layout>
