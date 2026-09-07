@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">الفواتير</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تفاصيل
                    الفاتورة</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title mg-b-0">تفاصيل الفاتورة رقم : {{ $invoices->invoice_number }}</h4>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <tbody>
                                <tr>
                                    <th scope="row">رقم الفاتورة</th>
                                    <td>{{ $invoices->invoice_number }}</td>
                                    <th scope="row">تاريخ الاصدار</th>
                                    <td>{{ $invoices->invoice_Date }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">تاريخ الاستحقاق</th>
                                    <td>{{ $invoices->Due_date }}</td>
                                    <th scope="row">القسم</th>
                                    <td>{{ $invoices->section->section_name }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">المنتج</th>
                                    <td>{{ $invoices->product }}</td>
                                    <th scope="row">مبلغ التحصيل</th>
                                    <td>{{ number_format($invoices->Amount_collection, 2) }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">مبلغ العمولة</th>
                                    <td>{{ number_format($invoices->Amount_Commission, 2) }}</td>
                                    <th scope="row">الخصم</th>
                                    <td>{{ number_format($invoices->Discount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">نسبة الضريبة</th>
                                    <td>{{ $invoices->Rate_VAT }}</td>
                                    <th scope="row">قيمة الضريبة</th>
                                    <td>{{ number_format($invoices->Value_VAT, 2) }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">الاجمالي شامل الضريبة</th>
                                    <td class="text-primary font-weight-bold">{{ number_format($invoices->Total, 2) }}</td>
                                    <th scope="row">الحالة الحالية</th>
                                    <td>
                                        @if ($invoices->Value_Status == 1)
                                            <span class="badge badge-success">{{ $invoices->Status }}</span>
                                        @elseif($invoices->Value_Status == 2)
                                            <span class="badge badge-danger">{{ $invoices->Status }}</span>
                                        @else
                                            <span class="badge badge-warning">{{ $invoices->Status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">ملاحظات</th>
                                    <td colspan="3">{{ $invoices->note }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                         <a href="{{ route('invoices.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
@endsection
