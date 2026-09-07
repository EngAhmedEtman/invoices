<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        //================= احصائية نسبة تنفيذ الحالات =======================

      $count_all =Invoice::count();
      $count_invoices1 = Invoice::where('Value_Status', 1)->count();
      $count_invoices2 = Invoice::where('Value_Status', 2)->count();
      $count_invoices3 = Invoice::where('Value_Status', 3)->count();

      if($count_invoices2 == 0){
          $nspainvoices2=0;
      }
      else{
          $nspainvoices2 = $count_invoices2/ $count_all*100;
      }

        if($count_invoices1 == 0){
            $nspainvoices1=0;
        }
        else{
            $nspainvoices1 = $count_invoices1/ $count_all*100;
        }

        if($count_invoices3 == 0){
            $nspainvoices3=0;
        }
        else{
            $nspainvoices3 = $count_invoices3/ $count_all*100;
        }


        return view('dashboard', compact('nspainvoices1', 'nspainvoices2', 'nspainvoices3'));
    }
}
