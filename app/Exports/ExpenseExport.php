<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ExpenseExport implements FromCollection, WithHeadings, WithMapping
{
    // The expenses will be passed to the constructor
    protected $expenses;

    public function __construct(Collection $expenses)
    {
        $this->expenses = $expenses;
    }

    /**
     * Return the collection of expenses.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->expenses;
    }

    /**
     * Define the headings for the Excel sheet.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Expense Name',
            'Expense Description',
            'Amount',
            'Payment Type',
            'Transaction ID',
            'Bill No.',
            'Expensed By',
            'Added On',
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param mixed $expense
     * @return array
     */
    public function map($expense): array
    {
        return [
            $expense->expense_name,
            $expense->expense_desc,
            $expense->amount,
            $expense->payment_type,
            $expense->transaction_id,
            $expense->bill_no,
            $expense->expensed_by,
            $expense->added_on ? Carbon::parse($expense->added_on)->format('d-M-Y H:i:s') : null, // Format date
        ];
    }
}
