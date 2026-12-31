@props(['kind', 'action', 'datesRequired' => false])
<form class="filter" data-filter="{{ $kind }}" action="{{ url($action) }}" method="GET">
    <div class="field"><label for="start_date">From</label><input type="date" id="start_date" name="start_date" @required($datesRequired)></div>
    <div class="field"><label for="end_date">To</label><input type="date" id="end_date" name="end_date" @required($datesRequired)></div>
    {{ $slot }}
    <button type="submit" class="btn"><x-icon name="funnel" />Filter</button>
    <a class="btn ghost" href="{{ url()->current() }}"><x-icon name="rotate-ccw" />Reset</a>
</form>
