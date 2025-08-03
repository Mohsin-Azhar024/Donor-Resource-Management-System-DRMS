@include('header')
<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px;"> Admissions</h2>
        <button id="addDonorBtn" class="btn btn-primary" style="float: right; margin: 10px;"><a href="/add_admission" style="text-decoration:none;color:white;">Add Admission</a></button>
    </div>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif
    <form action="{{ url('admission/export') }}" method="GET">
        <div class="input-group mt-2">
            <select name="type" style="width: 150px;margin-top:5px;" class="form-control" required>
                <option value="">Select Excel Format</option>
                <option value="xlsx">XLSX</option>
                <option value="csv">CSV</option>
                <option value="xls">XLS</option>
            </select><br>
            <button type="submit" class="btn btn-success" style="float: left;margin-top:0px;">Export</button>
        </div>
    </form>

<table id="example" class="display" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Name/Father</th>
            {{-- <th>Email</th> --}}
            <th>Address</th>
            <th>Mobile</th>
            <th>Class/Section/Attendance</th>
            <th>Monthly Scholarship/Stationary</th>
            <th>Action</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th>Name/Father</th>
            {{-- <th>Email</th> --}}
            <th>Address</th>
            <th>Mobile</th>
            <th>Class/Section/Attendance</th>
            <th>Monthly Scholarship/Stationary</th>
            <th>Action</th>
        </tr>
    </tfoot>
    <tbody>
        @if($admissions)
            @foreach($admissions as $admission)
            <tr>
                <td>
                    @if($admission->student_image)
                    <img src="https://lfo.test/upload/{{ $admission->student_image }}" width="100px" height="100px" alt="">
                    @endif
                    {{ $admission->name }} S/O {{ $admission->father_name }}</td>
                {{-- <td>{{ $admission->email }}</td> --}}
                <td>{{ $admission->address }}</td>
                <td>{{ $admission->mobile }}</td>
                <td>{{ $admission->class }}/{{ $admission->section }}/{{ $admission->attendance }}</td>
                <td>{{ $admission->monthly_scholarship }}/{{ $admission->total_stationary_amount }}</td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('report.send', ['id' => $admission->id]) }}" class="action-link">
                            <span class="status delivered">Send Report</span>
                        </a>
                        <a href="{{ route('admissions.stationary', ['id' => $admission->id]) }}" class="action-link">
                            <span class="status pending">Show Stationary</span>
                        </a>
                        <a href="{{ route('admissions.edit', ['id' => $admission->id]) }}" class="action-link">
                            <span class="status inProgress">Edit</span>
                        </a>
                        <a href="{{ route('admissions.delete', ['id' => $admission->id]) }}" class="action-link">
                            <span class="status return">Delete</span>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>

</div>


<script>
$(document).ready(function() {
    $.fn.DataTable.ext.pager.numbers_length = 5;
    $('#example').DataTable({
        "pagingType": "full_numbers",
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('.navigation ul li a');

        // Function to set the active class based on localStorage value
        function setActiveLink() {
            const activeLink = localStorage.getItem('activeLink');
            if (activeLink) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === activeLink) {
                        link.classList.add('active');
                    }
                });
            }
        }

        // Set the active class on page load
        setActiveLink();

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                // Remove active class from all links
                navLinks.forEach(link => link.classList.remove('active'));

                // Add active class to the clicked link
                this.classList.add('active');

                // Store the clicked link's href in localStorage
                localStorage.setItem('activeLink', this.getAttribute('href'));
            });
        });
    });
</script>

<!-- =========== Scripts =========  -->
<script src="{{ asset('js/main.js') }}"></script>

<!-- ====== ionicons ======= -->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
