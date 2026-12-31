@props(['action', 'filters' => []])
<form action="{{ url($action) }}" method="GET" class="export">
    <label for="exportType" class="sr">File format</label>
    <select name="type" id="exportType" required>
        <option value="xlsx">Excel (XLSX)</option>
        <option value="xls">Excel 97 (XLS)</option>
        <option value="csv">CSV</option>
    </select>
    @foreach ($filters as $filter)<input type="hidden" name="{{ $filter }}" data-export="{{ $filter }}">@endforeach
    <button type="submit" class="btn ghost"><x-icon name="download" />Export</button>
</form>
