<?php

namespace App\Http\Controllers;

use App\Models\invoices_details;
use App\Models\invoice_attachments;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoicesDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(invoices_details $invoices_details)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $invoices = Invoice::where('id',$id)->first();
        $details = invoices_details::where('id_Invoice',$id)->get();
        $attachments = invoice_attachments::where('invoice_id',$id)->get();

        return view('invoices.invoices_details', compact('invoices','details','attachments'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoices_details $invoices_details)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($invoice_number, Request $request)
{
    $attachment = invoice_attachments::findOrFail($request->id_file);

    // حذف الملف من السيرفر
    $path = public_path("Attachments/{$invoice_number}/{$request->file_name}");
    if (file_exists($path)) {
        unlink($path);
    }

    // حذف من DB
    $attachment->delete();

    return back()->with('message', 'تم حذف المرفق بنجاح');
}



    public function view_file($invoice_number, $file_name)
{
$path = public_path("Attachments/{$invoice_number}/{$file_name}");

if (!file_exists($path)) {
    return response()->json([
        'status' => false,
        'message' => 'الملف غير موجود أو تم حذفه'
    ], 404);
}
return response()->file($path);
}


public function download($invoice_number, $file_name)
{
$path = public_path("Attachments/{$invoice_number}/{$file_name}");

if (!file_exists($path)) {
    return response()->json([
        'status' => false,
        'message' => 'الملف غير موجود أو تم حذفه'
    ], 404);
}

return response()->download($path);

}





}
