@include('header')
<div style="margin:30px">
    <div class="cardHeader">
        <h2 style="padding: 10px 10px;"> Payments</h2>
    </div>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <table id="example" class="display" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Added On</th>
                <th>Action</th>
            </tr>
        </tfoot>
        <tbody>
            @if($payments )
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->name }}</td>
                <td>{{ $payment->email }}</td>
                <td><span class="status delivered">{{ $payment->amount ?? 'null' }}</span></td>
                <td>{{ $payment->added_on }}</td>
                <td>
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
