@include('header')
<div style="margin:50px">
    <div class="card-header mb-4">
        <h2 class="mb-0">Donnors</h2>
        
    </div>
    <div class="card mb-4" style="padding: 20px; background-color: #f1f1f1; border-radius: 10px;">
        <h4>Total Donations: <span id="totalDonationsSpan">{{ number_format($totalDonations, 2) }}</span></h4>
    </div>
    <form id="filterForm" action="{{ url('donnor/filter') }}" method="GET" class="filter-form">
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

        <!-- Donnor Type -->
        <div class="col-md-3 mb-3">
            <label for="donnor_type" class="label-text">Donnor Type:</label>
            <select name="donnor_type" id="donnor_type" class="form-control">
                <option value="">Select Donnor Type</option>
                <option value="temporary">Temporary</option>
                <option value="permanent">Permanent</option>
            </select>
        </div>

        <!-- Filter Button -->
        <div class="col-md-3 mb-3 text-center">
            <button type="button" id="filterBtn" class="btn btn-primary w-100" style="float:left;">Filter</button>
        </div>
    </div>
</form>


   <!-- Export Form with Filter Parameters -->
<form action="{{ url('donnor/export') }}" method="GET">
    <div class="input-group mt-2">
        <select name="type" style="width: 150px;margin-top:5px;" class="form-control" required>
            <option value="">Select Excel Format</option>
            <option value="xlsx">XLSX</option>
            <option value="csv">CSV</option>
            <option value="xls">XLS</option>
        </select><br>

        <!-- Hidden Inputs for Filter Parameters -->
        <input type="hidden" name="start_date" id="hidden_start_date">
        <input type="hidden" name="end_date" id="hidden_end_date">
        <input type="hidden" name="donnor_type" id="hidden_donnor_type">
        
        <button type="submit" class="btn btn-success" style="float: left;margin-top:0px;">Export</button>
    </div>
</form>

    <button id="addDonorBtn" class="btn btn-primary" style="float: right; margin-top: 10px;">
            <a href="/add_donnor" style="text-decoration:none;color:white;">Add Donnor</a>
        </button>
    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <table id="example" class="table table-striped table-bordered mt-4">
        <thead>
            <tr>
                <th>Donnor ID</th>
                <th>Donnor Type</th>
                <th>Name</th>
                <th>Address</th>
                <th>Mobile</th>
                <th>Monthly Fixed Donnation</th>
                <th>Total Amount</th>
                <th>Last Payment Date</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Donnor ID</th>
                <th>Donnor Type</th>
                <th>Name</th>
                <th>Address</th>
                <th>Mobile</th>
                <th>Monthly Fixed Donnation</th>
                <th>Total Amount</th>
                <th>Last Payment Date</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody id="donnorData">
            @if($donnors)
                @foreach($donnors as $donnor)
                <tr>
                    <td>{{ $donnor->sno }}</td>
                    <td>{{ $donnor->donnor_type }}</td>
                    <td>{{ $donnor->name }}</td>
                    <td>{{ $donnor->address }}</td>
                    <td>{{ $donnor->mobile }}</td>
                    <td>{{ $donnor->fixed_donation }}</td>
                    <td>{{ $donnor->total_amount ?? 'null' }}</td>
                    <td>{{ $donnor->last_payment_date ?? 'null' }}</td>
                    <td>{{ $donnor->added_on }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('payments.show', ['id' => $donnor->id]) }}" class="action-link">
                                <span class="status delivered">Payments</span>
                            </a>
                            <a href="{{ route('donnors.edit', ['id' => $donnor->id]) }}" class="action-link">
                            <span class="status inProgress">Edit</span>
                            </a>
                            <a href="{{ route('donnors.delete', ['id' => $donnor->id]) }}" class="action-link">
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
$(document).ready(function() {
    $('#filterBtn').on('click', function() {
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var donnor_type = $('#donnor_type').val();

        // Pass filter values to the export form
        $('#hidden_start_date').val(start_date);
        $('#hidden_end_date').val(end_date);
        $('#hidden_donnor_type').val(donnor_type);

        $.ajax({
            url: "{{ url('donnor/filter') }}",
            method: "GET",
            data: {
                start_date: start_date,
                end_date: end_date,
                donnor_type: donnor_type
            },
            success: function(response) {
                var tableBody = $('#donnorData');
                tableBody.empty(); // Clear existing data

                // Update total donations display
                $('#totalDonationsSpan').text(new Intl.NumberFormat().format(response.totalDonations));

                if (response.donnors && response.donnors.length > 0) {
                    $.each(response.donnors, function(index, donnor) {
                        var row = `<tr>
                            <td>${donnor.sno}</td>
                            <td>${donnor.donnor_type}</td>
                            <td>${donnor.name}</td>
                            <td>${donnor.address}</td>
                            <td>${donnor.mobile}</td>
                            <td>${donnor.fixed_donation ?? 'null'}</td>
                            <td>${donnor.total_amount ?? 'null'}</td>
                            <td>${donnor.last_payment_date ?? 'null'}</td>
                            <td>${donnor.added_on}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/payment/${donnor.id}" class="action-link">
                                        <span class="status delivered">Payments</span>
                                    </a>
                                    <a href="/edit/${donnor.id}" class="action-link">
                                        <span class="status inProgress">Edit</span>
                                    </a>
                                    <a href="/delete/${donnor.id}" class="action-link">
                                        <span class="status return">Delete</span>
                                    </a>
                                </div>
                            </td>
                        </tr>`;
                        tableBody.append(row);
                    });
                } else {
                    tableBody.append('<tr><td colspan="10" class="text-center">No data found</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                alert("An error occurred while fetching data.");
            }
        });
    });
});



</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('.navigation ul li a');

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

        setActiveLink();

        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                navLinks.forEach(link => link.classList.remove('active'));
                this.classList.add('active');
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
