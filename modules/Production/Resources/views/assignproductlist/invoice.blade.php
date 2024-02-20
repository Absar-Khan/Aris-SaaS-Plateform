@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection
<style>
    .invoice-title h2, .invoice-title h3 {
        display: inline-block;
    }

    .table > tbody > tr > .no-line {
        border-top: none;
    }

    .table > thead > tr > .no-line {
        border-bottom: none;
    }

    .table > tbody > tr > .thick-line {
        border-top: 2px solid;
    }
        </style>
@section('content')

<div class="container">
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="row" style="margin-left:20px">
        <div class="col-xs-12 mt-5">
    		<div class="invoice-title">
    			<h2>Invoice</h2><h3 class="pull-right"></h3>
    		</div>
    		<hr>
    		<div class="row">
    			<div class="col-xs-6">
    				<address>
    				<strong>Billed To:</strong><br>
    					John Smith<br>
    					1234 Main<br>

    				</address>
    			</div>
    			<div class="col-xs-6 text-right">
    				<address>
        			<strong>Shipped To:</strong><br>
    					Jane Smith<br>
    					1234 Main<br>
    				</address>
    			</div>
    		</div>
    		<div class="row">
    			<div class="col-xs-6">
    				<address>
    					<strong>Payment Method:</strong><br>
    					Visa ending ** 4242<br>
    					jsmith@email.com
    				</address>
    			</div>
    			<div class="col-xs-6 text-right">
    				<address>
    					<strong>Order Date:</strong><br>
    					March 7, 2014<br><br>
    				</address>
    			</div>
    		</div>
    	</div>
    </div>

    <div class="row">
    	<div class="col-md-12 mt-5">
    		<div class="panel panel-default">
    			<div class="panel-heading">
    				<h3 class="panel-title"><strong>Order summary</strong></h3>
    			</div>
    			<div class="panel-body">
    				<div class="table-responsive">
    					<table class="table table-condensed">
    						<thead class="table-header">
                                <tr>
        							<td><strong>Product Name</strong></td>
        							<td class="text-center"><strong>Unit Price</strong></td>
        							<td class="text-center"><strong>Quantity</strong></td>
        							<td class="text-center"><strong>Discount</strong></td>
        							<td class="text-right"><strong>Total</strong></td>
                                </tr>
    						</thead>
    						<tbody>
    							<!-- foreach ($order->lineItems as $line) or some such thing here -->
    							<tr>
    								<td>{{$purchase->product->name}}</td>
    								<td class="text-center">{{$purchase->unit_price}}</td>
    								<td class="text-center">{{$purchase->quantity}}</td>
    								<td class="text-right">{{$purchase->discount}}</td>
    								<td class="text-right">{{$purchase->total}}</td>
    							</tr>
                                <div class="col-xs-5">
                                    <table class="table text-right">
                                        <tbody><tr>
                                            <td>
                                                <p> <strong>Sub Total :</strong></p>
                                            </td>
                                            <td>
                                                <p>{{$purchase->total}}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p> <strong>Grand Total :</strong></p>
                                            </td>
                                            <td>
                                                <p>{{$purchase->total}}</p>
                                            </td>
                                        </tr>
                                    </tbody></table>
                                </div>
    						</tbody>
    					</table>
    				</div>
                    <button class="btn btn-primary" onclick="window.print();">Print</button>
                    {{-- <a href="{{ route('purchase.download',$foodpurchase->id) }}"><button class="btn btn-success">Download PDF</button></a> --}}
    			</div>
    		</div>
    	</div>
    </div>
</div>
@endsection
