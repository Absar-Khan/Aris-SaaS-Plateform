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
    				<strong>Supplier Name:</strong><br>
    					{{optional($food->supplier)->name}}<br>
    				</address>
    			</div>
    		</div>
    		<div class="row">
    			<div class="col-xs-6">
    				<address>
    					<strong>Purchased Date:</strong><br>
    					{{$food->purchase_date}}<br>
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
        							<td><strong>Food Name</strong></td>
        							<td class="text-center"><strong>Unit Price</strong></td>
        							<td class="text-center"><strong>Quantity</strong></td>
        							<td class="text-center"><strong>Discount</strong></td>
        							<td class="text-right"><strong>Total</strong></td>
                                </tr>
    						</thead>
    						<tbody>
    							<!-- foreach ($order->lineItems as $line) or some such thing here -->
    							<tr>
    								<td>{{$food->foodlist->name}}</td>
    								<td class="text-center">{{$food->unit_price}}</td>
    								<td class="text-center">{{$food->quantity.'.'.optional($food->foodlist->unit)->name}}</td>
    								<td class="text-center">{{$food->discount}}</td>
    								<td class="text-right">{{$food->total}}</td>
    							</tr>
                                <div class="col-xs-5">
                                    <table class="table text-right">
                                        <tbody><tr>
                                            <td>
                                                <p> <strong>Sub Total :</strong></p>
                                            </td>
                                            <td>
                                                <p>{{$food->total}}</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <p> <strong>Grand Total :</strong></p>
                                            </td>
                                            <td>
                                                <p>{{$food->total}}</p>
                                            </td>
                                        </tr>
                                    </tbody></table>
                                </div>
    						</tbody>
    					</table>
    				</div>
                    <button class="btn btn-primary" onclick="window.print();">Print</button>
    			</div>
    		</div>
    	</div>
    </div>
</div>
@endsection
