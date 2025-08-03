@include('header')

<div class="cardHeader">
  <h2 style="padding: 10px 10px;">Edit Staff</h2>
</div>

<div class="form-box"> 
    <form action="{{ route('staff.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $staff->id }}">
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
                <label for="name">Name</label>
            </div>
            <div class="col-75">
                <input type="text" id="name" name="name" placeholder="Enter name.." value="{{ $staff->name }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="email">Email</label>
            </div>
            <div class="col-75">
                <input type="email" id="email" name="email" placeholder="Enter email.." value="{{ $staff->email }}">
            </div>
        </div>
        <div class="row">
            <div class="col-25">
                <label for="mobile">Mobile No</label>
            </div>
            <div class="col-75">
                <input type="number" id="mobile" name="mobile" placeholder="Your Mobile No.." value="{{ $staff->mobile }}">
            </div>
        </div>
        <div class="row">
            <button type="submit" style="margin-left:10px;">Update</button>
            <button type="button"><a href="/staff" style="text-decoration: none;color:white;">Back</a></button>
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
