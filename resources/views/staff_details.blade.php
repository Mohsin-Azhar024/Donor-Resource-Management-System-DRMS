@include('header')

<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px; font-size: 30px; color: #2C3E50;">Staff Details</h2>
    </div>

    <div class="card p-3 mb-4 shadow-sm rounded">
        <h4 class="font-weight-bold text-primary">{{ $staff->name }}</h4>
        <p><strong>Email:</strong> {{ $staff->email }}</p>
        <p><strong>Mobile:</strong> {{ $staff->mobile }}</p>
        <p><strong>Added On:</strong> {{ $staff->added_on }}</p>
    </div>

    <div class="row mt-4">
        <!-- Donations Section -->
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow-sm rounded">
                <h5 class="font-weight-bold text-success">Donations Received</h5>
                <table class="table table-striped table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Donor Name</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Transaction ID</th>
                            <th>Added On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                        <tr class="hoverable">
                            <td>{{ $donation->donor_name }}</td>
                            <td>{{ number_format($donation->amount, 2) }}</td>
                            <td>
                                @if($donation->payment_method == 'By Hand')
                                <span class="badge badge-secondary">By Hand</span>
                                @else
                                <span class="badge badge-primary">{{ $donation->payment_method }}</span>
                                @endif
                            </td>
                            <td>{{ $donation->transaction_id ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($donation->added_on)->format('d M, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="alert alert-warning">No donations received.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Expenses Section -->
        <div class="col-md-6 mb-4">
            <div class="card p-3 shadow-sm rounded">
                <h5 class="font-weight-bold text-danger">Expenses Made</h5>
                <table class="table table-striped table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Expense Name</th>
                            <th>Expense Desc</th>
                            <th>Amount</th>
                            <th>Payment Type</th>
                            <th>Transaction ID</th>
                            <th>Bill No</th>
                            <th>Added On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr class="hoverable">
                            <td>{{ $expense->expense_name }}</td>
                            <td>{{$expense->expense_desc }}</td>
                            <td>{{$expense->amount }}</td>
                            <td>{{ $expense->payment_type }}</td>
                            <td>{{ $expense->transaction_id }}</td>
                            <td>{{ $expense->bill_no }}</td>
                            <td>{{ \Carbon\Carbon::parse($expense->added_on)->format('d M, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="alert alert-warning">No expenses recorded.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.table').DataTable({
        "pagingType": "full_numbers",
        "responsive": true
    });

    // Adding hover effects
    $('.hoverable').hover(
        function() {
            $(this).css('background-color', '#f1f1f1');
        }, function() {
            $(this).css('background-color', '');
        }
    );
});
</script>
