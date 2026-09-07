<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\InvoiceCollection;

class InvoiceController extends Controller
{
    
    public function index()
    {
        $invoices = (Invoice::paginate(3));  
        return new InvoiceCollection($invoices);
    }


    // public function show($id)
    // {
    //     $invoice = Invoice::find($id);
    //     if($invoice){
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'تم جلب الفاتورة بنجاح',
    //             'data' => $invoice
    //         ]);
    //     }else{
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'الفاتورة غير موجودة',
    //             'data' => null
    //         ]);
    //     }
    // }


//     public function show(Invoice $invoice)
//     {
//         return response()->json([
//             'status' => true,
//             'message' => 'تم جلب الفاتورة بنجاح',
//             'data' => $invoice
//         ]);
// }

// 
    public function show(Invoice $invoice)
    {
        // $data = $invoice->only([
        //     'id',
        //     'invoice_number',
        //     'invoice_date',
        // ]);

        $data = new InvoiceResource($invoice);

        return response()->json([
            'status' => true,
            'message' => 'تم جلب الفاتورة بنجاح',
            'data' => $data
        ]);
}


public function store(Request $request)
{
    // 1. التحقق من البيانات
    $validated = $request->validate([
        'invoice_number' => 'required',
        'total_amount'        => 'required',
        // أضف باقي الحقول المطلوبة
    ]);

    try {
        // 2. إنشاء الفاتورة
        $invoice = Invoice::create($validated);

        // 3. إرجاع الرد
        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الفاتورة بنجاح',
            'data'    => $invoice
        ], 201); // 201 = Created
    } catch (\Exception $e) {
        // 4. التعامل مع أي خطأ
        return response()->json([
            'status'  => false,
            'message' => 'حدث خطأ أثناء إضافة الفاتورة',
            'error'   => $e->getMessage()
        ], 500);
    }
}


}
