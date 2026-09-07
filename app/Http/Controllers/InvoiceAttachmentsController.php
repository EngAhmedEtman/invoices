<?php

namespace App\Http\Controllers;

use App\Models\invoice_attachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceAttachmentsController extends Controller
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

        $request->validate([
            'file_name' => 'mimes:pdf,jpeg,png,jpg'
        ],[
        'file_name.mimes' => 'صيغه المرفق يجب ان تكون pdf , jpeg , png , jpg'
        ]);

        $image = $request->file('file_name');
        $file_name = $image->getClientOriginalName();

        $attachments = new invoice_attachments();
            $attachments->file_name = $file_name;
            $attachments->invoice_number = $request->invoice_number;
            $attachments->created_by = Auth::user()->name;
            $attachments->invoice_id = $request->invoice_id;
            $attachments->save();

            // مسار الحفظ
            $destinationPath = public_path("Attachments/{$request->invoice_number}");

            // إنشاء الفولدر لو مش موجود
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0775, true);
            }

            // نقل الملف
            $image->move($destinationPath, $file_name);




        session()->flash('message', 'تم اضافة الفاتورة بنجاح');
        session()->flash('alert-type', 'success');
        return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show(invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invoice_attachments $invoice_attachments)
    {
        //
    }




}
