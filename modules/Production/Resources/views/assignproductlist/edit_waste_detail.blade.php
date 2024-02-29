@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Production Stock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Update Production Waste</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form
                            action="{{ route('productionlist.updatedetail', ['waste_id' => $waste->id, 'assign_id' => $assign_id]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div id="form-group-date" class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Product Name*</label>
                                    <input step=".01" type="text" class="form-control form-control"
                                        placeholder="Enter Id" value="{{ optional($waste->assignproduct->product)->name }}" readonly>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-6">
                                    <label class="form-control-label" for="amount">Category Name*</label>
                                    <input step=".01" type="text" id="amount" class="form-control form-control"
                                        placeholder="Enter Expense Name"
                                        value="{{ optional($waste->assignproduct->product->productioncategory)->name }}" readonly>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-6">
                                    <label class="form-control-label" for="amount">Shed*</label>
                                    <input step=".01" type="text" id="amount" class="form-control form-control"
                                        placeholder="Enter Expense Name"
                                        value="{{ optional($waste->assignproduct->shedassign->shed)->title }}" readonly>
                                </div>

                                <div id="form-group-date" class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Batch*</label>
                                    <input step=".01" type="text" id="reference" class="form-control form-control"
                                        placeholder="Enter Expense Amount"
                                        value="{{ optional($waste->assignproduct->shedassign)->batch_title }}" readonly>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-6">
                                    <label class="form-control-label" for="reference">Product In Stock*</label>
                                    <input step=".01" type="number" id="reference" class="form-control form-control"
                                        placeholder="Enter Paid Amount" value="{{ $waste->quantity }}" readonly>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-6">
                                    <label class="form-control-label" for="reference">Waste Quantity*</label>
                                    <input step=".01" type="number" name="wasted_quantity" id="reference"
                                        class="form-control form-control" placeholder="Enter Paid Amount"
                                        value="{{ $waste->wasted_quantity }}" required="">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Wasted Date*</label>
                                    <input step=".01" type="date" name="wasted_date" id="reference"
                                        class="form-control form-control" placeholder="" value="{{ $waste->wasted_date }}"
                                        required="">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Description</label>
                                    <textarea name="note" id="reference" class="form-control form-control" placeholder="Enter Description"
                                        required="">{{ $waste->note }}</textarea>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary text-white">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="row align-items-center justify-content-xl-between">
            </div>
        </footer>
    </div>
@endsection
