@include('header')
<div class="cardHeader">
  <h2 style="padding: 10px 10px;">Add Admission</h2>
</div>
<div class="form-box"> 
  
    <form action="{{ route('admissions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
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
                <input type="text" id="name" name="name" placeholder="Enter name.." value="{{ old('name') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="bform">B-Form Number</label>
            </div>
            <div class="col-75">
                <input type="number" id="bform" name="bform" placeholder="Enter B-Form.." value="{{ old('bform') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="name">Father Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="father_name" name="father_name" placeholder="Enter Father name.." value="{{ old('name') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="father_cnic">Father CNIC</label>
            </div>
            <div class="col-75">
                <input type="number" id="father_cnic" name="father_cnic" placeholder="Enter Father cnic.." value="{{ old('father_cnic') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mother_name">Mother Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="mother_name" name="mother_name" placeholder="Enter Mother name.." value="{{ old('mother_name') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mother_cnic">Mother CNIC</label>
            </div>
            <div class="col-75">
                <input type="number" id="mother_cnic" name="mother_cnic" placeholder="Enter Mother cnic.." value="{{ old('mother_cnic') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="email">Email</label>
            </div>
            <div class="col-75">
                <input type="email" id="email" name="email" placeholder="Enter email.." value="{{ old('email') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="address">Address</label>
            </div>
            <div class="col-75">
                <input type="text" id="address" name="address" placeholder="Enter  address.." value="{{ old('address') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mobile">Mobile No</label>
            </div>
            <div class="col-75">
                <input type="number" id="mobile" name="mobile" placeholder="Your Mobile No.." value="{{ old('mobile') }}">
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
                     <option  value="orphan">Orphan</option>
                     <option  value="sepration">Sepration</option>
                     <option  value="disabled">Disabled</option>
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
                <label for="class_section">Class</label>
            </div>
            <div class="col-75">
                <input type="text" id="class" name="class" placeholder="Enter  class .." value="{{ old('class') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="class_section">Section</label>
            </div>
            <div class="col-75">
                <input type="text" id="section" name="section" placeholder="Enter  section .." value="{{ old('section') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="attendance">Attendance</label>
            </div>
            <div class="col-75">
                <input type="text" id="attendance" name="attendance" placeholder="Enter  attendance.." value="{{ old('attendance') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="monthly_scholarship">Monthly Scholarship</label>
            </div>
            <div class="col-75">
                <input type="number" id="monthly_scholarship" name="monthly_scholarship" placeholder="Enter monthly scholarship.." value="{{ old('monthly_scholarship') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="test_report">Test Report</label>
            </div>
            <div class="col-75">
                <input type="text" id="test_report" name="test_report" placeholder="Enter  test report.." value="{{ old('test_report') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="institution">Institution</label>
            </div>
            <div class="col-75">
                <input type="text" id="institution" name="institution" placeholder="Enter  Institution .." value="{{ old('institution') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="tutor">Tutor</label>
            </div>
            <div class="col-75">
                <input type="text" id="tutor" name="tutor" placeholder="Enter  tutor .." value="{{ old('tutor') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="house">House Number</label>
            </div>
            <div class="col-75">
                <input type="text" id="house" name="house" placeholder="Enter  house .." value="{{ old('house') }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="date">Date</label>
            </div>
            <div class="col-75">
                <input type="date" id="date" name="date" placeholder="Select date.." value="{{ old('date') }}">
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