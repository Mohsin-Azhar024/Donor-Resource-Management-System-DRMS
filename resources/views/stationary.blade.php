@include('header')
<div class="cardHeader">
  <h2 style="padding: 10px 10px;margin-left:30px;">Add Stationary</h2>
</div>
<div class="form-box"> 
  
  <form action="{{ route('stationary.create') }}" method="POST">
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
        <label for="name">Stationary Product</label>
    </div>
    <div class="col-75">
        <input type="text" id="stationary_product" name="stationary_product" placeholder="Your stationary product.." value="{{ old('stationary_product') }}">
    </div>
</div>
    <div class="row">
        <div class="col-25">
            <label for="name">Enter Amount</label>
        </div>
        <div class="col-75">
            <input type="number" id="amount" name="amount" placeholder="Your Amount.." value="{{ old('amount') }}">
        </div>
    </div>
    
    <div class="row">
        <div class="col-25">
            <label for="name">Transaction ID</label>
        </div>
        <div class="col-75">
            <input type="number" id="transaction_id" name="transaction_id" placeholder="Your Transaction ID.." value="{{ old('transaction_id') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="name">Invoice ID</label>
        </div>
        <div class="col-75">
            <input type="text" id="invoice_id" name="invoice_id" placeholder="Your invoice ID.." value="{{ old('invoice_id') }}">
        </div>
    </div>
    <div class="row">
        <div class="col-25">
            <label for="date">Date</label>
        </div>
        <div class="col-75">
            <input type="date" id="date" name="date" value="{{ old('date') }}">
        </div>
    </div>
    <div class="row">
        <button type="submit"  style="margin-left:10px;">Add Stationary</button>
        <button type="button"><a href="/admission" style="text-decoration: none;color:white;">Back</a></button>
    </div>
</form>


</div>


<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px;"> Stationary History:</h2>
    </div>

<table id="example" class="display" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Student Name</th>
            <th> Stationary Product</th>
            <th> Amount</th>
            <th> Transaction ID</th>
            <th> Invoice ID</th>
            <th>Added On</th>
            <th>Action</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th>Student Name</th>
            <th> Stationary Product</th>
            <th> Amount</th>
            <th> Transaction ID</th>
            <th> Invoice ID</th>
            <th>Added On</th>
            <th>Action</th>
        </tr>
    </tfoot>
    <tbody>
        @if($stationarys)
        @foreach ($stationarys as $stationary)
        <tr>
            <td>{{ $admission->name }}</td>
            <td><span class="status delivered">{{ $stationary->stationary_product }}</span></td>
            <td>{{ $stationary->amount }}</td>
            <td>{{ $stationary->transaction_id }}</td>
            <td>{{ $stationary->invoice_id }}</td>
            <td>{{ $stationary->formatted_added_on }}</td>
            <td>
                <a href="{{ route('stationary.delete', ['id' => $stationary->id]) }}" style="text-decoration: none;">
                    <span class="status return">Delete</span>
                </a>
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