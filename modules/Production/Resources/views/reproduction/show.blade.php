@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
<div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
</div>
<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title text-center">Reproduction Details</h2>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Shed: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{optional($repo->shedassign->shed)->sh_no.':'.optional($repo->shedassign->shed)->title}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Batch: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{optional($repo->shedassign)->batch_title}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>LiveStock: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{optional($repo->livestockvariant->livestock)->name}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>LiveStock Variant: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{optional($repo->livestockvariant)->title}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Reproduction Quantity: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{$repo->birth_quantity}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Birth Date: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{$repo->birth_date}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Approx Selling Price Per Quantity: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{$repo->selling_price}}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Description: </strong></p>
                </div>
                <div class="col-md-6">
                    <p>{{$repo->description}}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
