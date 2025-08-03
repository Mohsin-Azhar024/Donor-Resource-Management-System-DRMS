@include('header')

<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px;">Expenses</h2>
        <button id="addDonorBtn" class="btn btn-primary" style="float: right; margin: 10px;">
            <a href="/add_expense" style="text-decoration:none;color:white;">Add Expense</a>
        </button>
    </div>

    <!-- Total Expense Card -->
    <div class="card mb-4" style="padding: 20px; background-color: #f1f1f1; border-radius: 10px;">
        <h4>Total Expense: <span id="totalExpenseAmount">{{ number_format($total_expense, 2) }}</span></h4>
    </div>

    <form id="filterForm" action="{{ url('expense/filter') }}" method="GET" class="filter-form">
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
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    <form action="{{ url('expense/export') }}" method="GET">
        <div class="input-group mt-2">
            <select name="type" style="width: 150px;margin-top:5px;" class="form-control" required>
                <option value="">Select Excel Format</option>
                <option value="xlsx">XLSX</option>
                <option value="csv">CSV</option>
                <option value="xls">XLS</option>
            </select>
            <input type="hidden" name="start_date" id="exportStartDate">
            <input type="hidden" name="end_date" id="exportEndDate">
            <button type="submit" class="btn btn-success">Export</button>
        </div>
    </form>

    <table id="example" class="display" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Expense Name</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Transaction ID</th>
                <th>Bill No</th>
                <th>Expensed By</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @if($expenses)
                @foreach($expenses as $expense)
                <tr>
                    <td>{{ $expense->expense_name }}</td>
                    <td>{{ $expense->expense_desc }}</td>
                    <td>{{ $expense->amount }}</td>
                    <td>{{ $expense->payment_type }}</td>
                    <td>{{ $expense->transaction_id }}</td>
                    <td>{{ $expense->bill_no }}</td>
                    <td>{{ $expense->expensed_by }}</td>
                    <td>{{ $expense->added_on }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('expense.edit', ['id' => $expense->id]) }}" class="action-link">
                                <span class="status inProgress">Edit</span>
                            </a>
                            <a href="{{ route('expense.delete', ['id' => $expense->id]) }}" class="action-link">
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
    $(document).ready(function () {
        $.fn.DataTable.ext.pager.numbers_length = 5;
        $('#example').DataTable({
            "pagingType": "full_numbers",
        });

        // Date range filter functionality
        $('#filterForm').submit(function (e) {
            e.preventDefault();

            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();

            // Ensure both dates are selected
            if (!start_date || !end_date) {
                alert('Please select both start and end dates.');
                return;
            }

            // Refresh the table and update the total expense dynamically
            $.ajax({
                url: "{{ url('expense/filter') }}",
                method: "GET",
                data: {
                    start_date: start_date,
                    end_date: end_date
                },
                success: function (response) {
                    var tableBody = $('#example tbody');
                    tableBody.empty(); // Clear existing data

                    var totalExpense = 0; // Initialize total expense

                    // Loop through the filtered expense data and append rows to the table
                    $.each(response.expenses, function (index, expense) {
                        totalExpense += parseFloat(expense.amount); // Sum up the total expense

                        var row = '<tr>' +
                            '<td>' + expense.expense_name + '</td>' +
                            '<td>' + expense.expense_desc + '</td>' +
                            '<td>' + expense.amount + '</td>' +
                            '<td>' + expense.payment_type + '</td>' +
                            '<td>' + expense.transaction_id + '</td>' +
                            '<td>' + expense.bill_no + '</td>' +
                            '<td>' + expense.expensed_by + '</td>' +
                            '<td>' + expense.added_on + '</td>' +
                            '<td>' +
                            '<a href="/expense_edit/' + expense.id + '" class="action-link"><span class="status inProgress">Edit</span></a>' +
                            '<a href="/expense_delete/' + expense.id + '" class="action-link"><span class="status return">Delete</span></a>' +
                            '</td>' +
                        '</tr>';
                        tableBody.append(row);
                    });

                    // Update the total expense display
                    $('#totalExpenseAmount').text(totalExpense.toFixed(2));

                    // Update hidden export form fields with the current filter dates
                    $('#exportStartDate').val(start_date);
                    $('#exportEndDate').val(end_date);
                },
                error: function (xhr, status, error) {
                    alert('An error occurred while fetching data.');
                }
            });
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
