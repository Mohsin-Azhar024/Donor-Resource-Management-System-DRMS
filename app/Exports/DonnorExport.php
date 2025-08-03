<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class DonnorExport implements FromCollection, WithHeadings, WithMapping
{
    protected $donnors;

    public function __construct($donnors)
    {
        $this->donnors = $donnors;
    }

    public function collection()
    {
        return $this->donnors;
    }

    public function headings(): array
    {
        return [
            'Donnor ID',
            'Donnor Type',
            'Name',
            'Email',
            'Address',
            'Mobile No.',
            'Monthly Fixed Donation',
            'Total Amount',
            'Last Payment Date',
            'Received By',  // New column
            'Added On',
        ];
    }
    
    public function map($donnor): array
    {
        return [
            $donnor->sno,
            $donnor->donnor_type,
            $donnor->name,
            $donnor->email,
            $donnor->address,
            $donnor->mobile,
            $donnor->fixed_donation,
            $donnor->total_amount ?? 'null',
            $donnor->last_payment_date ?? 'null',
            $donnor->received_by ?? 'null',  // New field
            $donnor->added_on ? Carbon::parse($donnor->added_on)->format('d-M-Y H:i:s') : 'null',
        ];
    }
    
}

