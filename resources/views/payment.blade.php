@include('header')
<div class="cardHeader">
  <h2 style="padding: 10px 10px;margin-left:30px;">Add Payment</h2>
</div>
<div class="form-box"> 
  
  <form action="{{ route('payment.create') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $donor->id }}">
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
            <label for="amount">Enter Amount</label>
        </div>
        <div class="col-75">
            <input type="number" id="amount" name="amount" placeholder="Your Amount.." value="{{ old('amount') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="payment_type">Payment Method</label>
        </div>
        <div class="col-75">
            <input type="text" id="payment_type" name="payment_type" placeholder="Your payment type.." value="{{ old('payment_type') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="transaction_id">Transaction ID</label>
        </div>
        <div class="col-75">
            <input type="number" id="transaction_id" name="transaction_id" placeholder="Your Transaction ID.." value="{{ old('transaction_id') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="invoice_id">Invoice ID</label>
        </div>
        <div class="col-75">
            <input type="text" id="invoice_id" name="invoice_id" placeholder="Your invoice ID.." value="{{ old('invoice_id') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="received_by">Received BY</label>
        </div>
        <div class="col-75">
            <select name="received_by" id="received_by">
                <option value="">Select</option>
                @foreach($staffs as $staff)
                 <option value="{{$staff->name}}">{{$staff->name}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Added Date Input Field -->
    <div class="row">
        <div class="col-25">
            <label for="date">Payment Date</label>
        </div>
        <div class="col-75">
            <input type="date" id="date" name="date" placeholder="Select date.." value="{{ old('date') }}">
        </div>
    </div>

    <div class="row">
        <button type="submit" style="margin-left:10px;">Add Payment</button>
        <button type="button"><a href="/donnors" style="text-decoration: none;color:white;">Back</a></button>
    </div>
</form>

</div>

<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px;"> Payment History:</h2>
    </div>

<table id="example" class="display" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th> Amount</th>
            <th> Payment Method</th>
            <th> Transaction ID</th>
            <th> Invoice ID</th>
            <th> Received BY</th>
            <th>Added On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th> Amount</th>
            <th> Payment Method</th>
            <th> Transaction ID</th>
            <th> Invoice ID</th>
            <th> Received BY</th>
            <th>Added On</th>
            <th>Action</th>
        </tr>
    </tfoot>
    <tbody>
        @if($payments)
        @foreach ($payments as $payment)
        <tr>
            <td>{{ $donor->name }}</td>
            <td>{{ $donor->email }}</td>
            <td><span class="status delivered">{{ $payment->amount }}</span></td>
            <td>{{ $payment->payment_method }}</td>
            <td>{{ $payment->transaction_id }}</td>
            <td>{{ $payment->invoice_id }}</td>
            <td>{{ $payment->received_by }}</td>
            <td>{{ $payment->formatted_added_on }}</td>
            <td>
                <a class="status delivered edit-btn"  style="cursor: pointer"
   data-id="{{ $payment->id }}" 
   data-amount="{{ $payment->amount }}" 
   data-payment_method="{{ $payment->payment_method }}" 
   data-transaction_id="{{ $payment->transaction_id }}" 
   data-invoice_id="{{ $payment->invoice_id }}" 
   data-received_by="{{ $payment->received_by }}">
   Edit
</a>


                <a href="{{ route('payment.delete', ['id' => $payment->id]) }}" style="text-decoration: none;">
                    <span class="status return">Delete</span>
                </a>
            </td>
        </tr>
        @endforeach
        @endif
    </tbody>
    
</table>
</div>

<div id="editPaymentModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Edit Payment</h2>
        <form id="editPaymentForm">
            @csrf
            <input type="hidden" id="edit_id" name="id">
            <div class="row">
                <label for="edit_amount">Amount</label>
                <input type="number" id="edit_amount" name="amount">
            </div>
            <div class="row">
                <label for="edit_payment_type">Payment Method</label>
                <input type="text" id="edit_payment_type" name="payment_type">
            </div>
            <div class="row">
                <label for="edit_transaction_id">Transaction ID</label>
                <input type="number" id="edit_transaction_id" name="transaction_id">
            </div>
            <div class="row">
                <label for="edit_invoice_id">Invoice ID</label>
                <input type="text" id="edit_invoice_id" name="invoice_id">
            </div>
            <div class="row">
                <label for="edit_received_by">Received By</label>
                <select id="edit_received_by" name="received_by">
                    <option value="">Select</option>
                    @foreach($staffs as $staff)
                        <option value="{{ $staff->name }}">{{ $staff->name }}</option>
                    @endforeach
                </select>
            </div>            
            <div class="row">
                <button type="submit">Update Payment</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#example').DataTable();

        
        $(".edit-btn").click(function() {
    $("#edit_id").val($(this).data("id"));
    $("#edit_amount").val($(this).data("amount"));
    $("#edit_payment_type").val($(this).data("payment_method"));
    $("#edit_transaction_id").val($(this).data("transaction_id"));
    $("#edit_invoice_id").val($(this).data("invoice_id"));

    // Set "Received By" dropdown
    let receivedBy = $(this).data("received_by");
    $("#edit_received_by").val(receivedBy);

    // Show the modal
    $("#editPaymentModal").fadeIn();
});




        // Close Modal when clicking "X" or outside the modal
        $(".close").click(function() {
            $("#editPaymentModal").fadeOut();
        });

        $(window).on('click', function(event) {
            if ($(event.target).is("#editPaymentModal")) {
                $("#editPaymentModal").fadeOut();
            }
        });

        // Submit AJAX Request
        $("#editPaymentForm").submit(function(e) {
    e.preventDefault();
    $.ajax({
        url: "{{ route('payment.update') }}",
        method: "POST",
        data: $(this).serialize(),
        success: function(response) {
            alert(response.message);
            location.reload();
        },
        error: function(xhr) {
            alert("Error updating payment.");
        }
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
