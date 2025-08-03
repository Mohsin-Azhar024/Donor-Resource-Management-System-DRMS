@include('header')

<div class="cardHeader">
  <h2 style="padding: 10px 10px;">Edit Donor</h2>
</div>

<div class="form-box"> 
  <form action="{{route('donors.update')}}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $donnor->id }}">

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
            <label for="donor_type">Donor Type</label>
        </div>
        <div class="col-75">
            <select id="donor_type" name="donor_type">
                <option value="temporary" {{ isset($donnor) && $donnor->donnor_type == 'temporary' ? 'selected' : (old('donor_type') == 'temporary' ? 'selected' : '') }}>Temporary</option>
                <option value="permanent" {{ isset($donnor) && $donnor->donnor_type == 'permanent' ? 'selected' : (old('donor_type') == 'permanent' ? 'selected' : '') }}>Permanent</option>
            </select>
        </div>
    </div>

    <div class="row">
      <div class="col-25">
          <label for="name">Donnor ID</label>
      </div>
      <div class="col-75">
          <input type="text" id="sno" name="sno" placeholder="Your Donnor ID.." value="{{ isset($donnor) ? $donnor->sno : old('sno') }}">
      </div>
  </div>
    <div class="row">
      <div class="col-25">
        <label for="name">Name</label>
      </div>
      <div class="col-75">
        <input type="text" id="name" name="name" placeholder="Your name.." value="{{ isset($donnor) ? $donnor->name : old('name') }}">
      </div>
    </div>

    <div class="row">
      <div class="col-25">
        <label for="email">Email</label>
      </div>
      <div class="col-75">
        <input type="email" id="email" name="email" placeholder="Your email.." value="{{ isset($donnor) ? $donnor->email : old('email') }}">
      </div>
    </div>

    <div class="row">
      <div class="col-25">
        <label for="address">Address</label>
      </div>
      <div class="col-75">
        <input type="text" id="address" name="address" placeholder="Your Address.." value="{{ isset($donnor) ? $donnor->address : old('address') }}">
      </div>
    </div>

    <div class="row">
      <div class="col-25">
        <label for="mobile">Mobile No</label>
      </div>
      <div class="col-75">
        <input type="number" id="mobile" name="mobile" placeholder="Your Mobile No.." value="{{ isset($donnor) ? $donnor->mobile : old('mobile') }}">
      </div>
    </div>
    <div class="row">
      <div class="col-25">
          <label for="fixed_donation">Monthly Fixed Donnation</label>
      </div>
      <div class="col-75">
          <input type="number" id="fixed_donation" name="fixed_donation" placeholder="Your Fixed Donnation .." value="{{ isset($donnor) ? $donnor->fixed_donation : old('fixed_donation') }}">
      </div>
  </div>
    <div class="row">
      <button type="submit"  style="margin-left:10px;"> Update</button>
      <button type="button"><a href="/donnors" style="text-decoration: none;color:white;">Back</a></button>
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
