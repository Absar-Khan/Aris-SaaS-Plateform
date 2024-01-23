@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--8">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Food Stock and Supplied to Shed</h3>
                            </div>
                        </div>
                        <a href="{{ route('purchase.view') }}"><button class="btn btn-primary mt-3">Add New
                                Purchase</button></a>
                        <button class="btn btn-secondary mt-3">Stock Report</button>
                        {{-- <a href="{{ route('setting.unit.create') }}"><button class="btn btn-success mt-3">Product Unit Setup</button></a> --}}
                    </div>
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                        </div>
                        <thead class="thead-light">
                            <tr>
                                <th>Sl.No.</th>
                                <th>Food Name</th>
                                <th>Assigned Shed and Batch</th>
                                <th>Total Purchased</th>
                                <th>Distribute</th>
                                <th style="width:30px;">Total Wasted</th>
                                <th style="width:30px;">In Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($foodlists as $food)
                                    @forelse($assignbatch as $batches)
                                        @if($food->foodlist_id===$batches->foodlist_id)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $food->foodlist?->name }}</td>
                                    <td>{{ $batches->shedassign->shed?->title .'  '.$batches->shedassign?->batch_title }}</td>
                                    <td style="width:30px;">{{ $food?->total }}</td>
                                    <td>{{ $batches->fooddistribute?->distribute }}</td>
                                    <td style="width:30px;">.....</td>
                                    <td width="30px">.....</td>
                                    {{-- <td>{{ $food->batch }}</td> --}}
                                    <td>
                                        <button type="button" class="btn btn-primary"
                                            style="padding: 5px 10px; font-size: 12px;" data-toggle="modal"
                                            data-target=".bd-example-modal-lg_{{ $food->id }}">Distribute Food</button>
                                        <a href="{{ route('stock.view',$food->id) }}"><button class="btn btn-secondary"
                                                style="padding: 5px 10px; font-size: 12px;">Distribute Reports</button></a>
                                                <button class="btn btn-success" data-toggle="modal"
                                                style="padding: 5px 10px; font-size: 12px;"
                                                data-target="#BatchFoodModal_{{ $food->id }}">Wasted Food</button>
                                            <button class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Food
                                                    Details</button>
                                    </td>
                                @else
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $food->foodlist?->name }}</td>
                                <td style="width:30px;">{{ $food?->total }}</td>
                                    <td style="width:30px;">{{ $food->fooddistribute?->distribute }}</td>
                                    <td style="width:30px;">.....</td>
                                    <td style="width:30px;">.....</td>
                                    {{-- <td>{{ $food->batch }}</td> --}}
                                    <td>
                                        <button type="button" class="btn btn-primary"
                                            style="padding: 5px 10px; font-size: 12px;" data-toggle="modal"
                                            data-target=".bd-example-modal-lg_{{ $food->id }}">Distribute Food</button>
                                        <a href="{{ route('stock.view',$food->id) }}"><button class="btn btn-secondary"
                                                style="padding: 5px 10px; font-size: 12px;">Distribute Reports</button></a>
                                                <button class="btn btn-success" data-toggle="modal"
                                                style="padding: 5px 10px; font-size: 12px;"
                                                data-target="#BatchFoodModal_{{ $food->id }}">Wasted Food</button>
                                                <button class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Food
                                                    Details</button>
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                                @empty
                                @endforelse
                            </div>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
    </div>
    </div>
    @forelse($foodlists as $food)
 <!-- Large modal -->
 @forelse($assignbatch as $batches)
 @if($food->foodlist_id===$batches->foodlist_id){

 <div class="modal fade bd-example-modal-lg_{{ $food->id }}" id="Modal" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="row">
                <div class="col-md-5 ml-5">
                    <label for="foodName" class="text-success">Food Name</label>
                </div>
                <div class="col-md-5">
                    <label for="quantity" class="text-success">Quantity</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5 ml-5">
                    <label for="foodName" class="text-success">{{ $food->foodlist?->name }}</label>
                </div>
                <div class="col-md-5">
                    <label for="quantity" class="text-success">{{ $food?->quantity }}</label>
                </div>
            </div>
            <!-- Table section -->

            <div class="row mt-3">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Shed</th>
                                <th>Batch</th>
                                <th>Everyday Need</th>
                                <th>Distribute</th>
                                <th>Note</th>
                                <th>Don't want to feed Now?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <form action="{{ route('stock.distribute') }}" method="post">
                                    @csrf
                                    <input type="hidden"  name="food_id" value="{{ $food->foodlist?->id }}">
                                    <input type="hidden" name="shed_assign" value="{{ $batches->shedassign?->id }}">
                                <td><input type="text" class="form-control" style="border: none;" value="{{ $batches->shedassign->shed?->title }}"></td>
                                <td><input type="text" class="form-control" style="border: none;" value="{{ $batches->shedassign?->batch_no }}"></td>
                                <td><input type="text" class="form-control" style="border: none;" value="{{ $batches?->demand }}"></td>
                                <input type="hidden" name="assign_batch" value="{{ $batches->id }}">
                                <td>
                                        <input type="text" class="form-control" name="distribute">
                                </td>
                                <td><input type="text" class="form-control" name="note"></td>
                                <td>
                                    <button class="btn btn-danger">Remove</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row mt-3">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-success" style="margin-left: 700px;">Submit</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
            <!-- End of Table section -->
        </div>
    </div>
</div>

<div class="modal fade" id="BatchFoodModal_{{ $food->id }}" tabindex="-1"
    role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddUnitModalLabel">Add Food</h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('batch.create') }}" method="post">
                    @csrf
                    <input type="Hidden" name="id" value="{{ $food->id }}">
                    <div class="row">
                        <div class="col-6">
                    <div class="form-group">
                        <label for="livestockName">Food Name:</label>
                        <input type="text" class="form-control text-success"
                            name="name" id="livestockName" readonly
                            value="{{ $food->foodlist->name }}">
                            <input type="hidden" class="form-control text-success"
                            name="id" id="livestockName" readonly
                            value="{{ $food->foodlist->id }}">
                    </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="livestockName">Quantity:</label>
                                <input type="text" class="form-control text-success"
                                    name="name" id="livestockName" readonly
                                    value="{{ $food->quantity }}">
                                    <input type="hidden" class="form-control text-success"
                                    name="id" id="livestockName" readonly
                                    value="{{ $food->supplier->id }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="livestockName">Everyday Demand:</label>
                        <input type="text" class="form-control" name="wast"
                            id="livestockName" placeholder="Wasted Quantity">
                    </div>
                    <div class="form-group">
                        <label for="livestockDescription">Description:</label>
                        <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
}
@else
<div class="modal fade bd-example-modal-lg_{{ $batches->id }}" id="Modal" tabindex="-1" role="dialog"
    aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="row">
                <div class="col-md-5 ml-5">
                    <label for="foodName" class="text-success">Food Name</label>
                </div>
                <div class="col-md-5">
                    <label for="quantity" class="text-success">Quantity</label>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5 ml-5">
                    <label for="foodName" class="text-success">{{ $food->foodlist?->name }}</label>
                </div>
                <div class="col-md-5">
                    <label for="quantity" class="text-success">{{ $food?->quantity }}</label>
                </div>
            </div>
            <!-- Table section -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Shed</th>
                                <th>Batch</th>
                                <th>Everyday Need</th>
                                <th>Distribute</th>
                                <th>Note</th>
                                <th>Don't want to feed Now?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $batches->shedassign->shed?->title }}</td>
                                <td>{{ $batches->shedassign?->batch_title }}</td>
                                <td>{{ $batches?->demand }}</td>
                                <td>
                                    <form action="" method="post">
                                        <input type="text" class="form-control">
                                </td>
                                <td><input type="text" class="form-control"></td>
                                <td>
                                    <button class="btn btn-danger">Remove</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row mt-3">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-success" style="margin-left: 700px;">Submit</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
            <!-- End of Table section -->
        </div>
    </div>
</div>
@endif
@empty

@endforelse
<div class="modal fade" id="BatchFoodModal_{{ $food->id }}" tabindex="-1"
    role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddUnitModalLabel">Add Food</h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('batch.create') }}" method="post">
                    @csrf

                    <input type="Hidden" name="id" value="{{ $food->id }}">
                    <div class="form-group">
                        <label for="livestockName">Food Name:</label>
                        <input type="text" class="form-control text-success"
                            name="name" id="livestockName" readonly
                            value="{{ $food->name }}">
                            <input type="hidden" class="form-control text-success"
                            name="id" id="livestockName" readonly
                            value="{{ $food->id }}">
                    </div>
                    <div class="form-group">
                        <label for="livestockName">Everyday Demand:</label>
                        <input type="text" class="form-control" name="demand"
                            id="livestockName" placeholder="Everyday Demand" value="">
                    </div>

                    <div class="form-group">
                        <label for="livestockDescription">Description:</label>
                        <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
    @endforelse
    {{-- <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script> --}}
@endsection
