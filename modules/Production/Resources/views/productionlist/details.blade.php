@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
{{ __('Livestock') }}
@endsection

<style>
    .custom-card {
        max-width: 500px;
    }
</style>

@section('content')
<div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
</div>
<div class="container mt-5">
    <div class="card custom-card">
        <div class="card-body">
            <h1 class="card-title" style="text-align:center;">Production Details</h1>
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Product Name
                <span class="badge bg-success">{{$product->name}}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Product Category
                <span class="badge bg-success">{{ optional($product->productioncategory)->name }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Product Unit
                <span class="badge bg-success">{{ optional($product->unit)->name }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Approx Selling Price Per Quantity*
                <span class="badge bg-success">{{$product->selling_price}}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                Note
                <span class="badge bg-success">{{$product->description}}</span>
            </li>
        </ul>
    </div>
</div>

@endsection
