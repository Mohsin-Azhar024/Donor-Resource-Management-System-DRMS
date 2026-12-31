<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class AdmissionExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Fetch all admissions from the database with total stationary amount
        $admissions = DB::table('admission')
            ->leftJoin('stationary', 'admission.id', '=', 'stationary.admission_id')
            ->select(
                'admission.id',
                'admission.name',
                'admission.bform',
                'admission.father_name',
                'admission.father_cnic',
                'admission.mother_name',
                'admission.mother_cnic',
                'admission.student_image',
                'admission.student_case',
                'admission.certificate_image',
                'admission.institution',
                'admission.tutor',
                'admission.house',
                'admission.email',
                'admission.address',
                'admission.mobile',
                'admission.class',
                'admission.section',
                'admission.attendance',
                'admission.monthly_scholarship',
                'admission.test_result',
                'admission.added_on',
                DB::raw('SUM(stationary.amount) as total_stationary_amount')
            )
            ->groupBy('admission.id', 'admission.name', 'admission.bform', 'admission.father_name', 'admission.father_cnic', 'admission.mother_name', 'admission.mother_cnic', 'admission.student_image', 'admission.student_case', 'admission.certificate_image', 'admission.institution', 'admission.tutor', 'admission.house', 'admission.email', 'admission.address', 'admission.mobile', 'admission.class', 'admission.section', 'admission.attendance', 'admission.monthly_scholarship', 'admission.test_result', 'admission.added_on')
            ->orderBy('admission.id', 'desc')
            ->get();

        // Format date fields if necessary
        foreach ($admissions as $admission) {
            $admission->added_on = $admission->added_on ? Carbon::parse($admission->added_on)->format('d-M-Y H:i:s') : null;
        }

        return $admissions;
    }

    /**
     * Define the headings for the Excel sheet.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Admission ID',
            'Name',
            'B Form',
            'Father Name',
            'Father CNIC',
            'Mother Name',
            'Mother CNIC',
            'Student Case',
            'Institution',
            'Tutor',
            'House',
            'Email',
            'Address',
            'Mobile',
            'Class',
            'Section',
            'Attendance',
            'Monthly Scholarship',
            'Test Result',
            'Total Stationary Amount', // Added this for the computed column
            'Added On',
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param mixed $admission
     * @return array
     */
    public function map($admission): array
    {
        return [
            $admission->id,
            $admission->name,
            $admission->bform,
            $admission->father_name,
            $admission->father_cnic,
            $admission->mother_name,
            $admission->mother_cnic,
            $admission->student_case,
            $admission->institution,
            $admission->tutor,
            $admission->house,
            $admission->email,
            $admission->address,
            $admission->mobile,
            $admission->class,
            $admission->section,
            $admission->attendance,
            $admission->monthly_scholarship,
            $admission->test_result,
            $admission->total_stationary_amount, // Added this for the computed column
            $admission->added_on,
        ];
    }
}
