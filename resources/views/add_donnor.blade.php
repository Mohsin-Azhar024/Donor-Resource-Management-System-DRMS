@include('header')
<div class="cardHeader">
  <h2 style="padding: 10px 10px;margin-left:30px;">Add Donor</h2>
</div>
<div class="form-box"> 
  <form action="{{ route('donors.store') }}" method="POST">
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

    <!-- Donor Type Dropdown -->
    <div class="row">
        <div class="col-25">
            <label for="donor_type">Donor Type</label>
        </div>
        <div class="col-75">
            <select id="donor_type" name="donor_type" onchange="togglePaymentFields()">
                            <option>Choose Donnor Type</option>
                <option value="temporary" {{ old('donor_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                <option value="permanent" {{ old('donor_type') == 'permanent' ? 'selected' : '' }}>Permanent</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-25">
            <label for="sno">Donor ID</label>
        </div>
        <div class="col-75">
            <input type="text" id="sno" name="sno" placeholder="Your Donor ID.." value="{{ old('sno') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="name">Name</label>
        </div>
        <div class="col-75">
            <input type="text" id="name" name="name" placeholder="Your name.." value="{{ old('name') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="email">Email</label>
        </div>
        <div class="col-75">
            <input type="email" id="email" name="email" placeholder="Your email.." value="{{ old('email') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="address">Address</label>
        </div>
        <div class="col-75">
            <input type="text" id="address" name="address" placeholder="Your Address.." value="{{ old('address') }}">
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
            <label for="fixed_donation">Monthly Fixed Donation</label>
        </div>
        <div class="col-75">
            <input type="number" id="fixed_donation" name="fixed_donation" placeholder="Your Fixed Donation.." value="{{ old('fixed_donation') }}">
        </div>
    </div>
    
    <!-- Temporary Donor Payment Fields (Visible only for temporary donors) -->
    <div id="payment-fields" style="display:none;">
        <div class="row">
            <div class="col-25">
                <label for="payment_amount">Payment Amount</label>
            </div>
            <div class="col-75">
                <input type="number" id="payment_amount" name="payment_amount" placeholder="Enter payment amount">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="payment_type">Payment Method</label>
            </div>
            <div class="col-75">
                <input type="text" id="payment_type" name="payment_type" placeholder="Enter payment type">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="transaction_id">Transaction ID</label>
            </div>
            <div class="col-75">
                <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter transaction ID">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="invoice_id">Invoice ID</label>
            </div>
            <div class="col-75">
                <input type="text" id="invoice_id" name="invoice_id" placeholder="Enter invoice ID">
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
    </div>

    <!-- Added Date Input Field -->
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
        <button type="button"><a href="/donors" style="text-decoration: none;color:white;">Back</a></button>
    </div>
  </form>
</div>

<script>
    function togglePaymentFields() {
        var donorType = document.getElementById("donor_type").value;
        var paymentFields = document.getElementById("payment-fields");

        // Show payment fields if the donor is temporary
        if (donorType === 'temporary') {
            paymentFields.style.display = "block";
        } else {
            paymentFields.style.display = "none";
        }
    }
</script>

<!-- =========== Scripts ========= -->
<script src="{{ asset('js/main.js') }}"></script>

<!-- ====== ionicons ======= -->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
