@if (session('success'))
    <p class="alert ok" role="status"><x-icon name="circle-check" />{{ session('success') }}</p>
@endif
@if (session('error'))
    <p class="alert bad" role="alert"><x-icon name="circle-alert" />{{ session('error') }}</p>
@endif
@if ($errors->any())
    <div class="alert bad" role="alert">
        <x-icon name="circle-alert" />
        <div><b>Please check these fields:</b>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    </div>
@endif
