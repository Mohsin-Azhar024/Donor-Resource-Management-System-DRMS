<x-layout title="Edit admission" :subtitle="$admission->name" active="admissions">
    <form class="card form" action="{{ route('admissions.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $admission->id }}">
        <fieldset><legend>Student</legend><div class="grid">
            <x-field name="name" label="Name" :value="$admission->name" required autocomplete="off" />
            <x-field name="bform" label="B-Form number" :value="$admission->bform" required inputmode="numeric" autocomplete="off" />
            <x-field name="student_case" label="Case" :value="$admission->student_case" :options="['orphan' => 'Orphan', 'sepration' => 'Separation', 'disabled' => 'Disabled']" required />
        </div></fieldset>
        <fieldset><legend>Family and contact</legend><div class="grid">
            <x-field name="father_name" label="Father's name" :value="$admission->father_name" required autocomplete="off" />
            <x-field name="father_cnic" label="Father's CNIC" :value="$admission->father_cnic" required inputmode="numeric" autocomplete="off" />
            <x-field name="mother_name" label="Mother's name" :value="$admission->mother_name" required autocomplete="off" />
            <x-field name="mother_cnic" label="Mother's CNIC" :value="$admission->mother_cnic" inputmode="numeric" autocomplete="off" />
            <x-field name="mobile" label="Mobile number" :value="$admission->mobile" type="tel" inputmode="numeric" autocomplete="off" pattern="[0-9]{10,15}" hint="10 to 15 digits, no spaces" required />
            <x-field name="email" label="Email" :value="$admission->email" type="email" hint="Monthly reports go to this address." autocomplete="off" />
            <x-field name="address" label="Address" :value="$admission->address" required wide autocomplete="off" />
        </div></fieldset>
        <fieldset><legend>School</legend><div class="grid">
            <x-field name="institution" label="Institution" :value="$admission->institution" />
            <x-field name="tutor" label="Tutor" :value="$admission->tutor" />
            <x-field name="class" label="Class" :value="$admission->class" required />
            <x-field name="section" label="Section" :value="$admission->section" />
            <x-field name="house" label="House number" :value="$admission->house" />
            <x-field name="attendance" label="Attendance" :value="$admission->attendance" placeholder="95%" />
            <x-field name="test_report" label="Test result" :value="$admission->test_result" />
            <x-field name="monthly_scholarship" label="Monthly scholarship (Rs.)" :value="$admission->monthly_scholarship" type="number" />
        </div></fieldset>
        <fieldset><legend>Pictures</legend><div class="grid">
            <x-field name="student_image" label="Student picture" type="file" hint="JPG, PNG or GIF, up to 5 MB. Leave empty to keep the current one." />
            <x-field name="certificate_image" label="Case certificate" type="file" hint="JPG, PNG or GIF, up to 5 MB. Leave empty to keep the current one." />
        </div></fieldset>
        <x-form-actions label="Save changes" back="/admission" />
    </form>
</x-layout>
