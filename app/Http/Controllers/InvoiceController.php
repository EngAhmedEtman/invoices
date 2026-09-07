<?php

namespace App\Http\Controllers;

use App\Notifications\InvoicePaid;
use App\Notifications\InvoiceAdded;
use App\Models\Invoice;
use App\Models\invoices_details;
use App\Models\invoice_attachments;
use Illuminate\Support\Facades\Auth;
use App\Models\Section;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InvoicesExport;
use App\Exports\InvoicesExportReport;


class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = Invoice::all();
        return view('invoices.invoices', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sections = Section::all();
        $invoices = Invoice::all();
        return view('invoices.create', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $invoice = Invoice::create([
            'invoice_number' => $request->invoice_number,
            'invoice_Date' => $request->invoice_Date,
            'user_id' => Auth::user()->id,
            'Due_date' => $request->Due_date,
            'product' => $request->product,
            'section_id' => $request->section,
            'Amount_collection' => $request->Amount_collection,
            'Amount_Commission' => $request->Amount_Commission,
            'Discount' => $request->Discount,
            'Value_VAT' => $request->Value_VAT,
            'Rate_VAT' => $request->Rate_VAT,
            'Total' => $request->Total,
            'Status' => 'غير مدفوعة',
            'Value_Status' => 2,
            'note' => $request->note,
        ]);

        $invoice_id = $invoice->id;

        invoices_details::create([
            'id_Invoice' => $invoice_id,
            'invoice_number' => $request->invoice_number,
            'product' => $request->product,
            'section' => $request->section,
            'status' => 'غير مدفوعة',
            'value_status' => 2,
            'Payment_Date' => $request->Payment_Date,
            'note' => $request->note,
            'user' => Auth::user()->name,
        ]);

        if ($request->hasFile('pic')) {

            $invoice_number = $request->invoice_number;
            $image = $request->file('pic');
            $file_name = $image->getClientOriginalName();

            $attachments = new invoice_attachments();
            $attachments->file_name = $file_name;
            $attachments->invoice_number = $invoice_number;
            $attachments->created_by = Auth::user()->name;
            $attachments->invoice_id = $invoice_id;
            $attachments->save();

            // مسار الحفظ
            $destinationPath = public_path("Attachments/{$invoice_number}");

            // إنشاء الفولدر لو مش موجود
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0775, true);
            }

            // نقل الملف
            $image->move($destinationPath, $file_name);
        }

        $user = User::get();
        Notification::send($user, new InvoiceAdded($invoice));

        session()->flash('message', 'تم اضافة الفاتورة بنجاح');
        session()->flash('alert-type', 'success');
        return redirect('invoices/create');
    }

    public function show($id)
    {
        $invoices = Invoice::findOrFail($id);
        return view('invoices.show', compact('invoices'));
    }


    public function Status_show($id)
    {
        $invoices = Invoice::findOrFail($id);
        return view('invoices.status_update', compact('invoices'));
    }

    public function Status_Update($id, Request $request)
    {
        $invoices = Invoice::findOrFail($id);

        if ($request->Status === 'مدفوعة') {

            $invoices->update([
                'Value_Status' => 1,
                'Status' => $request->Status,
                'Payment_Date' => $request->Payment_Date,
            ]);

            invoices_Details::create([
                'id_invoice' => $request->invoice_id,
                'invoice_number' => $request->invoice_number,
                'product' => $request->product,
                'Section' => $request->Section,
                'Status' => $request->Status,
                'Value_Status' => 1,
                'note' => $request->note,
                'Payment_Date' => $request->Payment_Date,
                'user' => (Auth::user()->name),
            ]);
        } else {
            $invoices->update([
                'Value_Status' => 3,
                'Status' => $request->Status,
                'Payment_Date' => $request->Payment_Date,
            ]);
            invoices_Details::create([
                'id_Invoice' => $request->invoice_id,
                'invoice_number' => $request->invoice_number,
                'product' => $request->product,
                'Section' => $request->Section,
                'Status' => $request->Status,
                'Value_Status' => 3,
                'note' => $request->note,
                'Payment_Date' => $request->Payment_Date,
                'user' => (Auth::user()->name),
            ]);
        }
        session()->flash('Status_Update');
        return redirect('/invoices');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $invoices = Invoice::where('id', $id)->first();
        $sections = Section::all();

        return view('invoices.edit', compact('invoices', 'sections'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoice $invoices)
    {
        $invoices = Invoice::findOrFail($request->invoice_id);
        $invoices->update([
            'invoice_number' => $request->invoice_number,
            'invoice_Date' => $request->invoice_Date,
            'Due_date' => $request->Due_date,
            'product' => $request->product,
            'section_id' => $request->Section,
            'Amount_collection' => $request->Amount_collection,
            'Amount_Commission' => $request->Amount_Commission,
            'Discount' => $request->Discount,
            'Value_VAT' => $request->Value_VAT,
            'Rate_VAT' => $request->Rate_VAT,
            'Total' => $request->Total,
            'note' => $request->note,
        ]);

        session()->flash('edit', 'تم تعديل الفاتورة بنجاح');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invoice $invoices, Request $request)
    {
        $id = $request->invoice_id;
        $invoices = Invoice::where('id', $id)->first();
        $Details = invoice_attachments::where('invoice_id', $id)->first();

        $id_page = $request->id_page;


        if (!$id_page == 2) {

            if (!empty($Details->invoice_number)) {

                Storage::disk('public_uploads')->deleteDirectory($Details->invoice_number);
            }

            $invoices->forceDelete();
            session()->flash('delete_invoice');
            return redirect('/invoices');

        } else {

            $invoices->delete();
            session()->flash('archive_invoice');
            return redirect('/invoices');
        }

    }

    public function getProducts($id)
    {
        $products = DB::table("products")->where("section_id", $id)->pluck("product_name", "id");
        return response()->json($products);
    }


    public function Print_invoice($id)
    {
        $invoices = Invoice::where('id', $id)->first();
        return view('invoices.Print_invoice', compact('invoices'));
    }

    public function export()
    {
        return Excel::download(new InvoicesExport, 'قائمة الفواتير.xlsx');
    }


    public function exportReport(Request $request)
    {
        return Excel::download(
            new InvoicesExportReport($request->all()),
            'filtered_invoices.xlsx'
        );
    }


    public function makeAsReadAll(Request $request)
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    }



    public function makeAsReadOne($id)
    {
        $notification = Auth::user()->unreadNotifications()->where('id', $id)->first();

        $invoice_id = null;

        if ($notification) {
            $notification->markAsRead();
            $invoice_id = $notification->data['id']; // Extract ID from data
        } else {
            // Fallback: Try to find in read notifications if valid ID
            $notification = Auth::user()->notifications()->where('id', $id)->first();
            if ($notification) {
                $invoice_id = $notification->data['id'];
            }
        }

        if ($invoice_id) {
            return redirect()->route('invoices.show', $invoice_id);
        }

        return back();
    }





}