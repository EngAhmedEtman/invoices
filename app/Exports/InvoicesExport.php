<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvoicesExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Invoice::all();
        // return Invoice::where('status', 'غير مدفوعة')->get();
        // return Invoice::select('id', 'invoice_number', 'invoice_date', 'due_date', 'product', 'section', 'amount_collection', 'amount_commission', 'discount', 'value_vat', 'rate_vat', 'total', 'status', 'value_status', 'note', 'created_at', 'updated_at')->get();  
    }
}
