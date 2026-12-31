<x-layout title="Add admission" active="admissions">
    <form class="card form" action="{{ route('admissions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <fieldset><legend>Student</legend><div class="grid">
            <x-field name="name" label="Name" required autocomplete="off" />
            <x-field name="bform" label="B-Form number" required inputmode="numeric" autocomplete="off" />
            <x-field name="student_case" label="Case" :options="['orphan' => 'Orphan', 'sepration' => 'Separation', 'disabled' => 'Disabled']" required />
            <x-field name="date" label="Admission date" type="date" :value="now()->toDateString()" required />
        </div></fieldset>
        <fieldset><legend>Family and contact</legend><div class="grid">
            <x-field name="father_name" label="Father's name" required autocomplete="off" />
            <x-field name="father_cnic" label="Father's CNIC" required inputmode="numeric" autocomplete="off" />
            <x-field name="mother_name" label="Mother's name" required autocomplete="off" />
            <x-field name="mother_cnic" label="Mother's CNIC" inputmode="numeric" autocomplete="off" />
            <x-field name="mobile" label="Mobile number" type="tel" inputmode="numeric" autocomplete="off" pattern="[0-9]{10,15}" hint="10 to 15 digits, no spaces" required />
            <x-field name="email" label="Email" type="email" hint="Monthly reports go to this address." autocomplete="off" />
            <x-field name="address" label="Address" required wide autocomplete="off" />
        </div></fieldset>
        <fieldset><legend>School</legend><div class="grid">
            <x-field name="institution" label="Institution" />
            <x-field name="tutor" label="Tutor" />
            <x-field name="class" label="Class" required />
            <x-field name="section" label="Section" />
            <x-field name="house" label="House number" />
            <x-field name="attendance" label="Attendance" placeholder="95%" />
            <x-field name="test_report" label="Test result" />
            <x-field name="monthly_scholarship" label="Monthly scholarship (Rs.)" type="number" />
        </div></fieldset>
        <fieldset><legend>Pictures</legend><div class="grid">
            <x-field name="student_image" label="Student picture" type="file" hint="JPG, PNG or GIF, up to 5 MB" />
            <x-field name="certificate_image" label="Case certificate" type="file" hint="JPG, PNG or GIF, up to 5 MB" />
        </div></fieldset>
        <x-form-actions label="Save admission" back="/admission" />
    </form>
</x-layout>
