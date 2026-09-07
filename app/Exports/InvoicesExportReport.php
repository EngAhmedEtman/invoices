<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InvoicesExportReport implements FromCollection, WithHeadings
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Invoice::query();

        if (isset($this->filters['type']) && $this->filters['type'] != '') {
            $query->where('Status', $this->filters['type']);
        }

        if (isset($this->filters['start_at']) && $this->filters['start_at'] != '') {
            $query->whereDate('invoice_Date', '>=', $this->filters['start_at']);
        }

        if (isset($this->filters['end_at']) && $this->filters['end_at'] != '') {
            $query->whereDate('invoice_Date', '<=', $this->filters['end_at']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'رقم الفاتورة',
            'تاريخ الفاتورة',
            'تاريخ الاستحقاق',
            'المنتج',
            'القسم',
            'التحصيل',
            'العمولة',
            'الضريبة',
            'الإجمالي',
            'الحالة',
        ];
    }
}
