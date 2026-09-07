@extends('layouts.master')

@section('title')
اضافة فاتورة
@stop

@section('page-header')

<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">الفواتير</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ اضافة فاتورة</span>
        </div>
    </div>
</div>
@endsection

@section('content')

@if (session()->has('Add')) <div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>{{ session()->get('Add') }}</strong> <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button> </div>
@endif

<div class="row">

        @if (session()->has('message'))
            <div class="alert alert-{{ session('alert-type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('message') }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('invoices.store') }}" method="post" enctype="multipart/form-data" autocomplete="off">
                    {{ csrf_field() }}

```


                <!-- 1 -->
                <div class="row">
                    <div class="col">
                        <label>رقم الفاتورة</label>
                        <input type="text" class="form-control" name="invoice_number" required>
                    </div>

                    <div class="col">
                        <label>تاريخ الفاتورة</label>
                        <input class="form-control" name="invoice_Date" type="date" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col">
                        <label>تاريخ الاستحقاق</label>
                        <input class="form-control" name="Due_date" type="date" required>
                    </div>
                </div>

                <!-- 2 -->
                <div class="row">
                    <div class="col">
                        <label>القسم</label>
                        <select name="section" class="form-control">
                            <option value="" selected disabled>حدد القسم</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section->id }}">{{ $section->section_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label>المنتج</label>
                        <select id="product" name="product" class="form-control"></select>
                    </div>

                    <div class="col">
                        <label>مبلغ التحصيل</label>
                        <input type="text" class="form-control" name="Amount_collection" oninput="this.value=this.value.replace(/[^0-9.]/g,'')">
                    </div>
                </div>

                <!-- 3 -->
                <div class="row">
                    <div class="col">
                        <label>مبلغ العمولة</label>
                        <input type="text" class="form-control" name="Amount_Commission" id="Amount_Commission" required oninput="this.value=this.value.replace(/[^0-9.]/g,''); myFunction();">
                    </div>

                    <div class="col">
                        <label>الخصم</label>
                        <input type="text" class="form-control" name="Discount" id="Discount" value="0" required oninput="this.value=this.value.replace(/[^0-9.]/g,''); myFunction();">
                    </div>

                    <div class="col">
                        <label>نسبة ضريبة القيمة المضافة</label>
                        <select name="Rate_VAT" id="Rate_VAT" class="form-control" onchange="myFunction()">
                            <option value="" selected disabled>حدد نسبة الضريبة</option>
                            <option value="5">5%</option>
                            <option value="10">10%</option>
                        </select>
                    </div>
                </div>

                <!-- 4 -->
                <div class="row">
                    <div class="col">
                        <label>قيمة ضريبة القيمة المضافة</label>
                        <input type="text" class="form-control" id="Value_VAT" name="Value_VAT" readonly>
                    </div>

                    <div class="col">
                        <label>الاجمالي شامل الضريبة</label>
                        <input type="text" class="form-control" id="Total" name="Total" readonly>
                    </div>
                </div>

                <!-- 5 -->
                <div class="row">
                    <div class="col">
                        <label>ملاحظات</label>
                        <textarea class="form-control" name="note" rows="3"></textarea>
                    </div>
                </div><br>

                <p class="text-danger">* صيغة المرفق pdf, jpeg, jpg, png </p>
                <h5 class="card-title">المرفقات</h5>
                <div class="col-sm-12 col-md-12">
                    <input type="file" name="pic" accept=".pdf,.jpg,.png">
                </div><br>

                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                </div>

            </form>
        </div>
    </div>
</div>
```

</div>

@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>

<script>
    var date = $('.fc-datepicker').datepicker({ dateFormat: 'yy-mm-dd' }).val();
</script>

<script>
$(document).ready(function() {
    $('select[name="section"]').on('change', function() {
        var sectionId = $(this).val();
        if (sectionId) {
            $.ajax({
                url: '/sections/' + sectionId + '/products', // بدون /products
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var $productSelect = $('#product');
                    $productSelect.empty();
                    $.each(data, function(id, name) {
                        $productSelect.append('<option value="' + name + '">' + name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                }
            });
        }
    });
});
</script>

<script>
function myFunction() {
    var Amount_Commission = parseFloat(document.getElementById("Amount_Commission").value) || 0;
    var Discount = parseFloat(document.getElementById("Discount").value) || 0;
    var Rate_VAT = parseFloat(document.getElementById("Rate_VAT").value) || 0;
    var Value_VAT = parseFloat(document.getElementById("Value_VAT").value)||0;

    var Amount_Commission2 = Amount_Commission - Discount;

     if (typeof Amount_Commission === 'undefined' || !Amount_Commission) {

                alert('يرجي ادخال مبلغ العمولة ');
     }else{
                    var intResults = Amount_Commission2 * Rate_VAT / 100;

                var intResults2 = parseFloat(intResults + Amount_Commission2);

                sumq = parseFloat(intResults).toFixed(2);

                sumt = parseFloat(intResults2).toFixed(2);

                document.getElementById("Value_VAT").value = sumq;

                document.getElementById("Total").value = sumt;

                }

}
</script>

@endsection
