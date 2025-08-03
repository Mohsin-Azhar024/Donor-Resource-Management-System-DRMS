@include('header')

<div class="cardHeader">
  <h2 style="padding: 10px 10px;">Edit Expence</h2>
</div>

<div class="form-box"> 
    <form action="{{ route('expense.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $expense->id }}">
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
                <label for="expense_name">Expense Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="expense_name" name="expense_name" placeholder="Enter expense name.." value="{{ $expense->expense_name }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="expense_desc">Expense Description</label>
            </div>
            <div class="col-75">
                <textarea id="expense_desc" name="expense_desc" placeholder="Enter expense description..">{{ $expense->expense_desc }}</textarea>
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="amount">Expense Amount</label>
            </div>
            <div class="col-75">
                <input type="number" id="amount" name="amount" placeholder="Enter expense amount.." value="{{ $expense->amount }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="payment_type">Payment Type</label>
            </div>
            <div class="col-75">
                <input type="text" id="payment_type" name="payment_type" placeholder="Enter payment type.." value="{{ $expense->payment_type }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="transaction_id">Transaction ID</label>
            </div>
            <div class="col-75">
                <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter transaction ID.." value="{{ $expense->transaction_id }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="bill_no">Bill No</label>
            </div>
            <div class="col-75">
                <input type="text" id="bill_no" name="bill_no" placeholder="Enter bill no.." value="{{ $expense->bill_no }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="expensed_by">Expensed By</label>
            </div>
            <div class="col-75">
                <select name="expensed_by" id="expensed_by">
                    <option value="">Select</option>
                    @foreach($staffs as $staff)
                    @if($staff->name==$expense->expensed_by)
                     <option selected value="{{$staff->name}}">{{$staff->name}}</option>
                    @else
                    <option value="{{$staff->name}}">{{$staff->name}}</option>
                    @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row">
            <button type="submit" style="margin-left:10px;">Update</button>
            <button type="button"><a href="/expence" style="text-decoration: none;color:white;">Back</a></button>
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
