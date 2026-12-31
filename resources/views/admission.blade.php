<x-layout title="Admissions" subtitle="Students supported by your organization" active="admissions">
    <x-slot:actions>
        <x-export action="admission/export" />
        <a class="btn" href="/add_admission"><x-icon name="plus" />Add admission</a>
    </x-slot:actions>

    <section class="card">
        <table class="data" data-order-col="0" data-order-dir="asc">
            <thead><tr><th>Student</th><th>Mobile</th><th>Class</th><th>Attendance</th><th class="num">Scholarship (Rs.)</th><th class="num">Stationery (Rs.)</th><th data-orderable="false"><span class="sr">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($admissions as $admission)
                    <tr>
                        <td data-order="{{ $admission->name }}"><span class="person"><x-avatar :name="$admission->name" :image="$admission->student_image" /><span>{{ $admission->name }}<small>Father: {{ $admission->father_name }} · {{ $admission->address }}</small></span></span></td>
                        <td>{{ $admission->mobile }}</td>
                        <td>{{ $admission->class }}{{ $admission->section ? ' ' . $admission->section : '' }}</td>
                        <td>{{ $admission->attendance ?: '–' }}</td>
                        <td class="num" data-order="{{ (float) $admission->monthly_scholarship }}">{{ number_format((float) $admission->monthly_scholarship) }}</td>
                        <td class="num" data-order="{{ (float) $admission->total_stationary_amount }}">{{ number_format((float) $admission->total_stationary_amount) }}</td>
                        <td class="acts">
                            <form action="{{ route('report.send', ['id' => $admission->id]) }}" method="POST">@csrf<button class="act" title="Send monthly report" aria-label="Send monthly report for {{ $admission->name }}"><x-icon name="send" /></button></form>
                            <a class="act" href="{{ route('admissions.stationary', ['id' => $admission->id]) }}" title="Stationery" aria-label="Stationery of {{ $admission->name }}"><x-icon name="notebook-pen" /></a>
                            <a class="act" href="{{ route('admissions.edit', ['id' => $admission->id]) }}" title="Edit" aria-label="Edit {{ $admission->name }}"><x-icon name="pencil" /></a>
                            <x-delete :url="route('admissions.delete', ['id' => $admission->id])" :name="$admission->name" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</x-layout>
