<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class InvoiceCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'status' => true,
            'message' => 'تم جلب الفواتير بنجاح',
            'data' => $this->collection->map(function($invoice){
                return [
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'invoice_date' => $invoice->invoice_date,
                    'due_date' => $invoice->due_date,
                    'total_amount' => $invoice->total_amount,
                    'status' => $invoice->status,
                    'customer_name' => $invoice->customer_name,
                    'customer_email' => $invoice->customer_email,
                    'customer_phone' => $invoice->customer_phone,
                    'customer_address' => $invoice->customer_address,
                    'notes' => $invoice->notes,
                    'created_at' => $invoice->created_at,
                    'updated_at' => $invoice->updated_at,
                ];
            }),
        ];
    }
}
