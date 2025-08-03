@include('header')
<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px;">Staff</h2>
        <button id="addStaffBtn" class="btn btn-primary" style="float: right; margin: 10px;">
            <a href="/add_staff" style="text-decoration:none;color:white;">Add Staff</a>
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Start and End Date Filter Form -->
    <form id="filterForm" action="{{ url('staff/filter') }}" method="GET" class="filter-form">
        <div class="row align-items-center">
            <!-- Start Date -->
            <div class="col-md-3 mb-3">
                <label for="start_date" class="label-text">Start Date:</label>
                <input type="date" name="start_date" id="start_date" class="form-control">
            </div>

            <!-- End Date -->
            <div class="col-md-3 mb-3">
                <label for="end_date" class="label-text">End Date:</label>
                <input type="date" name="end_date" id="end_date" class="form-control">
            </div>

            <!-- Filter Button -->
            <div class="col-md-3 mb-3 text-center">
                <button type="submit" class="btn btn-primary w-100" style="float:left;">Filter</button>
            </div>
        </div>
    </form>

    <!-- Export Form with Filter Parameters -->
<form id="exportForm" action="{{ url('staff/export') }}" method="GET">
    <div class="input-group mt-2">
        <select name="type" style="width: 150px;margin-top:5px;" class="form-control" required>
            <option value="">Select Excel Format</option>
            <option value="xlsx">XLSX</option>
            <option value="csv">CSV</option>
            <option value="xls">XLS</option>
        </select><br>
        <input type="hidden" name="start_date" id="exportStartDate">
        <input type="hidden" name="end_date" id="exportEndDate">
        <button type="submit" class="btn btn-success" style="float: left;margin-top:0px;">Export</button>
    </div>
</form>


    <!-- Staff Table -->
    <table id="example" class="display" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Total Donations Amount Received</th>
                <th>Total Expenses Amount</th>
                <th>Net Total</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Total Donations Amount Received</th>
                <th>Total Expenses Amount</th>
                <th>Net Total</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody>
            @if($staffs)
                @foreach($staffs as $staff)
                <tr>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>{{ $staff->mobile }}</td>
                    <td>
                        @foreach($payments as $payment)
                            @if($payment->name === $staff->name)
                                {{ $payment->total_amount_received }}
                            @endif
                        @endforeach
                    </td>
                    <td>
                        @foreach($expenses as $expense)
                            @if($expense->name === $staff->name)
                                {{ $expense->total_amount_expensed }}
                            @endif
                        @endforeach
                    </td>
                    <td>
                        @php
                            $totalReceived = 0;
                            $totalExpensed = 0;
                            foreach ($payments as $payment) {
                                if ($payment->name === $staff->name) {
                                    $totalReceived = $payment->total_amount_received;
                                    break;
                                }
                            }
                            foreach ($expenses as $expense) {
                                if ($expense->name === $staff->name) {
                                    $totalExpensed = $expense->total_amount_expensed;
                                    break;
                                }
                            }
                            $netTotal = $totalReceived - $totalExpensed;
                        @endphp
                        <span class="status delivered">{{ $netTotal }}</span>
                    </td>
                    <td>{{ $staff->added_on }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('staff.details', ['id' => $staff->id]) }}" class="action-link">
                                <span class="status delivered">View Details</span>
                            </a>
                            <a href="{{ route('staff.edit', ['id' => $staff->id]) }}" class="action-link">
                                <span class="status inProgress">Edit</span>
                            </a>
                            <a href="{{ route('staff.delete', ['id' => $staff->id]) }}" class="action-link">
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

<!-- Script for DataTable -->
<script>
$(document).ready(function() {
    $.fn.DataTable.ext.pager.numbers_length = 5;
    $('#example').DataTable({
        "pagingType": "full_numbers",
    });
});
</script>

<script>
    // Date range filter functionality
$('#filterForm').submit(function(e) {
    e.preventDefault();

    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();

    // Ensure both dates are selected
    if (!start_date || !end_date) {
        alert('Please select both start and end dates.');
        return;
    }

    // Refresh the table or fetch data based on the filter
    $.ajax({
        url: "{{ url('staff/filter') }}",
        method: "GET",
        data: {
            start_date: start_date,
            end_date: end_date
        },
        success: function(response) {
            var tableBody = $('#example tbody');
            tableBody.empty(); // Clear existing data

            // Loop through the filtered staff data and append rows to the table
            $.each(response.staffs, function(index, staff) {
                var row = '<tr>' +
                    '<td>' + staff.name + '</td>' +
                    '<td>' + staff.email + '</td>' +
                    '<td>' + staff.mobile + '</td>' +
                    '<td>' + staff.total_amount_received + '</td>' +
                    '<td>' + staff.total_amount_expensed + '</td>' +
                    '<td class="status delivered">' + staff.net_total + '</td>' +
                    '<td>' + staff.added_on + '</td>' +
                    '<td>' +
                        '<a href="/staff_details/' + staff.id + '" class="action-link"><span class="status delivered">View Details</span></a>' +
                    '<a href="/staff_edit/' + staff.id + '" class="action-link"><span class="status inProgress">Edit</span></a>' +
                    '<a href="/staff_delete/' + staff.id + '" class="action-link"><span class="status return">Delete</span></a>' +
                    '</td>' +
                '</tr>';
                tableBody.append(row);
            });

            // Update hidden export form fields with the current filter dates
            $('#exportStartDate').val(start_date);
            $('#exportEndDate').val(end_date);
        },
        error: function(xhr, status, error) {
            alert('An error occurred while fetching data.');
        }
    });
});

</script>


<!-- LocalStorage script for active link -->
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

<script src="{{ asset('js/main.js') }}"></script>

<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
