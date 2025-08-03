<?php
namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class StaffExport implements FromCollection, WithHeadings, WithMapping
{
    protected $staffData;

    // Accept staff data as a parameter
    public function __construct($staffData)
    {
        $this->staffData = $staffData;
    }

    public function collection()
    {
        $staffs = $this->staffData;

        // Fetch total payments and expenses for each staff member
        $payments = DB::table('payment')
            ->select('staff.name', DB::raw('SUM(payment.amount) as total_amount_received'))
            ->join('staff', 'payment.received_by', '=', 'staff.name')
            ->groupBy('staff.name')
            ->get()
            ->keyBy('name');

        $expenses = DB::table('expense')
            ->select('staff.name', DB::raw('SUM(expense.amount) as total_amount_expensed'))
            ->join('staff', 'expense.expensed_by', '=', 'staff.name')
            ->groupBy('staff.name')
            ->get()
            ->keyBy('name');

        // Add total payments and expenses to the staff data
        foreach ($staffs as $staff) {
            $totalReceived = $payments->get($staff->name)->total_amount_received ?? 0;
            $totalExpensed = $expenses->get($staff->name)->total_amount_expensed ?? 0;
            $staff->total_amount_received = $totalReceived;
            $staff->total_amount_expensed = $totalExpensed;
            $staff->net_total = $totalReceived - $totalExpensed;
            $staff->added_on = $staff->added_on ? Carbon::parse($staff->added_on)->format('d-M-Y H:i:s') : null;
        }

        return $staffs;
    }

    public function headings(): array
    {
        return [
            'Staff ID',
            'Name',
            'Email',
            'Mobile No.',
            'Total Amount Received',
            'Total Amount Expensed',
            'Net Total',
            'Added On',
        ];
    }

    public function map($staff): array
    {
        return [
            $staff->id,
            $staff->name,
            $staff->email,
            $staff->mobile,
            $staff->total_amount_received,
            $staff->total_amount_expensed,
            $staff->net_total,
            $staff->added_on,
        ];
    }
}
