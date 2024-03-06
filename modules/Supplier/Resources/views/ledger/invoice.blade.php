@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Supplier') }}
@endsection
@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div id="invoice">

        <div class="toolbar hidden-print mt-5">
            <div class="text-right">
                {{-- <button class="btn btn-info" onclick="window.print();"><i class="fa fa-print"></i> Print</button> --}}
                <a class="btn btn-info" href="javascript:void(0);" onclick="printPageArea('printableArea')"><i
                        class="fa fa-print"></i> Print</a>
            </div>
            <hr>
        </div>
        <div id="printableArea" class="invoice overflow-auto">
            <div style="min-width: 600px">
                <header>
                    <div class="row">
                        <div class="col company-details">
                            <h2 class="name">
                                <a href="#">
                                    {{ $setting->name ?? ''}}
                                </a>
                            </h2>
                            <div>{{ $setting->title ?? ''}}</div>
                            <div>{{ $setting->address ?? ''}}</div>
                            <div>{{ $setting->phone ?? ''}}</div>
                        </div>

                    </div>
                </header>
                <main>
                    <div class="row contacts">
                        <div class="col invoice-to" style="margin-left: 17px;">
                            <div class="text-gray-light">INVOICE To:</div>
                            <h2 class="to">{{ $setting->name ?? ''}}</h2>
                            <div class="address">{{ $setting->address ?? ''}}</div>
                            <div class="phone">{{ $setting->phone ?? ''}} </div>
                            <div class="email"><a href="{{ $setting->email ?? ''}}">{{ $setting->email ?? ''}}</a></div>
                        </div>
                        <div class="col invoice-to">
                            <div class="text-gray-light">PAYMENT To:</div>
                            <h2 class="to">{{ optional($purchase->supplier)->name }}</h2>
                            <div class="address">{{ optional($purchase->supplier)->name }}</div>
                            <div class="address">{{ optional($purchase->supplier)->phone }}</div>
                            <div class="email"><a href="{{ optional($purchase->supplier)->email }}">{{ optional($purchase->supplier)->email }}</a></div>
                        </div>

                        <div class="col invoice-to invoice">
                            <h1 class="invoice-id">#INVOICE</h1>
                            <div class="type">Invoice Type: {{ $purchase->purchase_type }}</div>

                            @if ($purchase->supplier && $purchase->supplier->supplierpayment)
                                @if ($purchase->total == $purchase->supplier->supplierpayment->sum('amount'))
                                    <span><strong>Payment Status :</strong></span><span class="badge btn-danger"> Paid</span>
                                @else
                                    <span><strong>Payment Status :</strong></span><span class="badge btn-danger"> Pending</span>
                                @endif
                            @else
                                <span><strong>Payment Status :</strong></span><span class="badge btn-danger"> N/A</span>
                            @endif
                        </div>

                    </div>
                    <table border="0" cellspacing="0" cellpadding="0">
                        <thead>
                            <tr>
                                <th>SL.No.</th>
                                <th class="text-left">Livestock Name</th>
                                <th class="text-right">Livestock Variant</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Quantity</th>
                                <th class="text-right">Discount</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="no">{{ $purchase->id }}</td>
                                <td class="text-left">{{ optional($purchase->livestock)->name }}</td>
                                <td class="text-center">{{ optional($purchase->variant)->title }}</td>
                                <td class="unit">{{ $purchase->unit_price }}</td>
                                <td class="qty">{{ $purchase->quantity }}</td>
                                <td class="text-center">{{ $purchase->discount }}</td>
                                <td class="total">{{ $purchase->total }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2">Sub Total</td>
                                <td>{{ $purchase->total }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2">Grand Total</td>
                                <td>{{ $purchase->total }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </main>
            </div>
        </div>
    </div>
@endsection

<style>
    body {
        font-family: 'Arial', sans-serif;
    }

    .invoice-to {
        padding-left: 6px;
        border-left: 3px solid #0087C3;
        float: left;
    }

    .invoice h1 {
        color: #0087C3;
        font-size: 2.4em;
        line-height: 1em;
        font-weight: normal;
        margin: 0 0 10px 0;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    function printPageArea(areaID) {
        var printWindow = window.open('', '_blank');
        var printableContent = document.getElementById(areaID).outerHTML;

        printWindow.document.open();
        printWindow.document.write('<html><head><title>Print Invoice</title>');
        // Embed the styles within the head tag
        printWindow.document.write('<style>' + getStyles() + '</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(printableContent);
        printWindow.document.write('</body></html>');
        printWindow.document.close();

        // Wait for the content to be fully loaded before printing
        printWindow.onload = function() {
            printWindow.print();
            printWindow.onafterprint = function() {
                // Close the window after printing
                printWindow.close();
            };
        };
    }

    function getStyles() {
        // Add your CSS styles here
        var styles = '';
        styles += 'body { font-family: "Arial", sans-serif; }';
        // Add other styles as needed
        return styles;
    }
</script>
