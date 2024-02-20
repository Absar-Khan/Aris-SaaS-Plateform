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
    <div class="row">
        <div class="col-xs-12 mt-5">
    		<div class="invoice-title">
    			<h2>Invoice</h2><h3 class="pull-right">Order # 123</h3>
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
    					Visa ending **** 4242<br>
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
                                    <td><strong>S.No.</strong></td>
        							<td><strong>LiveStock Name</strong></td>
        							<td class="text-center"><strong>Livestock variant</strong></td>
        							<td class="text-center"><strong>unit Price</strong></td>
        							<td class="text-center"><strong>Quantity</strong></td>
        							<td class="text-center"><strong>Discount</strong></td>
        							<td class="text-right"><strong>Totals</strong></td>
                                </tr>
    						</thead>
    						<tbody>
    							<!-- foreach ($order->lineItems as $line) or some such thing here -->
                                @forelse($data as $key )
                                <tr>

    								<td>{{ $key->purchased_date }}</td>
    								<td>{{ $key->livestock->name }}</td>
    								<td class="text-center">{{ $key->variant->title }}</td>
    								<td class="text-center">{{ $key->unit_price }}</td>
    								<td class="text-right">{{ $key->quantity }}</td>
    								<td class="text-right">{{ $key->discount }}</td>
    								<td class="text-right">{{ $key->total }}</td>
    							</tr>
                                @empty

                                @endforelse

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
