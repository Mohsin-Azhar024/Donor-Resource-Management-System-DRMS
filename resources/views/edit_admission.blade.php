@include('header')

<div class="cardHeader">
  <h2 style="padding: 10px 10px;">Edit Admission</h2>
</div>

<div class="form-box"> 
    <form action="{{ route('admissions.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id" value="{{ $admission->id }}">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
    
        <div class="row">
            <div class="col-25">
                <label for="name">Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="name" name="name" placeholder="Enter name.." value="{{ $admission->name }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="bform">B-Form Number</label>
            </div>
            <div class="col-75">
                <input type="number" id="bform" name="bform" placeholder="Enter B-Form.." value="{{ $admission->bform }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="name">Father Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="father_name" name="father_name" placeholder="Enter Father name.." value="{{ $admission->father_name }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="father_cnic">Father CNIC</label>
            </div>
            <div class="col-75">
                <input type="number" id="father_cnic" name="father_cnic" placeholder="Enter Father cnic.." value="{{ $admission->father_cnic }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mother_name">Mother Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="mother_name" name="mother_name" placeholder="Enter Mother name.." value="{{ $admission->mother_name }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mother_cnic">Mother CNIC</label>
            </div>
            <div class="col-75">
                <input type="number" id="mother_cnic" name="mother_cnic" placeholder="Enter Mother cnic.." value="{{ $admission->mother_cnic }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="email">Email</label>
            </div>
            <div class="col-75">
                <input type="email" id="email" name="email" placeholder="Enter email.." value="{{ $admission->email }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="address">Address</label>
            </div>
            <div class="col-75">
                <input type="text" id="address" name="address" placeholder="Enter address.." value="{{ $admission->address }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mobile">Mobile No</label>
            </div>
            <div class="col-75">
                <input type="number" id="mobile" name="mobile" placeholder="Your Mobile No.." value="{{ $admission->mobile }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="student_image">Student Picture</label>
            </div>
            <div class="col-75">
                <input type="file" id="student_image" name="student_image" placeholder="Enter email.." value="{{ old('student_image') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="student_case">Choose Case</label>
            </div>
            <div class="col-75">
                <select name="student_case" id="student_case">
                    <option value="">Select</option>
                    @if($admission->student_case=='orphan')
                    <option selected value="orphan">Orphan</option>
                    <option value="sepration">Sepration</option>
                    <option value="disabled">Disabled</option>
                    @elseif($admission->student_case=='sepration')
                    <option value="orphan">Orphan</option>
                    <option selected value="sepration">Sepration</option>
                    <option value="disabled">Disabled</option>
                     @elseif($admission->student_case=='disabled')
                     <option value="orphan">Orphan</option>
                     <option value="sepration">Sepration</option>
                     <option selected value="disabled">Disabled</option>
                     @else
                        <option value="orphan">Orphan</option>
                        <option value="sepration">Sepration</option>
                        <option value="disabled">Disabled</option>
                     @endif
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="certificate_image">Case Certificate Picture</label>
            </div>
            <div class="col-75">
                <input type="file" id="certificate_image" name="certificate_image" placeholder="Enter email.." value="{{ old('certificate_image') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="class">Class</label>
            </div>
            <div class="col-75">
                <input type="text" id="class" name="class" placeholder="Enter class.." value="{{ $admission->class }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="section">Section</label>
            </div>
            <div class="col-75">
                <input type="text" id="section" name="section" placeholder="Enter section.." value="{{ $admission->section }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="attendance">Attendance</label>
            </div>
            <div class="col-75">
                <input type="text" id="attendance" name="attendance" placeholder="Enter attendance.." value="{{ $admission->attendance }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="monthly_scholarship">Monthly Scholarship</label>
            </div>
            <div class="col-75">
                <input type="number" id="monthly_scholarship" name="monthly_scholarship" placeholder="Enter monthly scholarship.." value="{{ $admission->monthly_scholarship }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="test_report">Test Report</label>
            </div>
            <div class="col-75">
                <input type="text" id="test_report" name="test_report" placeholder="Enter test report.." value="{{ $admission->test_result }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="institution">Institution</label>
            </div>
            <div class="col-75">
                <input type="text" id="institution" name="institution" placeholder="Enter  Institution .." value="{{ $admission->institution }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="tutor">Tutor</label>
            </div>
            <div class="col-75">
                <input type="text" id="tutor" name="tutor" placeholder="Enter  tutor .." value="{{ $admission->tutor }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="house">House Number</label>
            </div>
            <div class="col-75">
                <input type="text" id="house" name="house" placeholder="Enter  house .." value="{{ $admission->house }}">
            </div>
        </div>
        <div class="row">
            <button type="submit" style="margin-left:10px;">Submit</button>
            <button type="button"><a href="/admission" style="text-decoration: none;color:white;">Back</a></button>
        </div>
    </form>
</div>

<!-- =========== Scripts =========  -->
<script src="{{ asset('js/main.js') }}"></script>
<!-- ====== ionicons ======= -->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
