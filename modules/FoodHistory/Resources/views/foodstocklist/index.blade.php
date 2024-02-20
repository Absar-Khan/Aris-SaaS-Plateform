@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

<style>
    .add-reproduction-button {
        margin-left: 850px;
        /* Adjust the value as needed */
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container mt-4">
        <div class="col-md-12 mt-2">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Food Stock List</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a href="{{ route('stock.create') }}" class="btn btn-sm btn-primary">
                                Add new Purchase
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th>Food Name</th>
                                <th>Assign shed and Batch</th>
                                <th>Total Purchase</th>
                                <th>Distribute</th>
                                <th>Total Wasted</th>
                                <th>In Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($food as $item)
                                <tr>
                                    <td>{{ $item->foodlist->name }}</td>
                                    <td>--</td>
                                    <td>{{ $item->total . '.' . $item->foodlist->unit->name }}</td>
                                    <td>{{$item->totalDistributed}}</td>
                                    <td>{{$item->totalwasted}}</td>
                                    <td>{{ $item->inStock . '.' . $item->foodlist->unit->name }}</td>
                                    <td>

                                        <a class="btn btn-primary btn-sm" href="{{route('stock.distribute',$item->id)}}">
                                            <i class="fa fa-plus"></i>
                                            Distribute Food</a>
                                            <a class="btn btn-warning btn-sm" href="{{route('stock.distributereport',$item->id)}}">
                                                <i class="fa fa-eye"></i>
                                                Distribute Reports</a>
                                        <a class="btn btn-info btn-sm" href="{{route('stock.foodwasted',$item->id)}}">
                                            <i class="fa fa-file"></i>
                                            Wasted Food</a>
                                        <a class="btn btn-success btn-sm" href="{{route('stock.wastedreport',$item->id)}}">
                                            <i class="fa fa-eye"></i>
                                            Wasted Reports</a>
                                    </td>

                                </tr>

                                <div class="modal fade" id="confirmDeleteModal_" tabindex="-1"
                                    aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="#" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                        Confirm Delete
                                                    </h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete this
                                                    data?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Distribut modal --}}

    {{-- <div class="modal fade" id="distributeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body" style="height: 100%;">
                    <form action="" method="post" enctype="multipart/form-data">
                        <table class="table">
                            <tbody>
                                <tr class="bg-info-light">
                                    <td>Food Name </td>
                                    <td>Stock Quantity </td>
                                </tr>
                                <tr class="bg-info-light">
                                    <td id="foodTitle">apple</td>
                                    <td id="foodStockQuantity">5 packet</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-striped table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th> Shed </th>
                                    <th> Batch </th>
                                    <th> Everyday Need </th>
                                    <th> Distribute<span class="text-danger">*</span></th>
                                    <th> Note </th>
                                    <th> Don't want to feed now? </th>
                                </tr>
                            </thead>
                            <tbody class="viewP" id="disableSubmitButton">
                                <tr>
                                    <td>01: Shed One <input type="hidden" name="fdd_shed_id[]" value="12"></td>
                                    <td>3: SO-3 <input type="hidden" name="fdd_batch_id[]" value="3"></td>
                                    <td>45 <input type="hidden" name="fdd_need_quantity[]" value="45"></td>
                                    <td><input type="text" name="fdd_distributed_quantity[]" class="form-control distributed_quantity_sum input__number" required=""></td>
                                    <td><input type="text" name="fdd_description" class="form-control"></td>
                                    <td><button type="button" class="btn btn-danger remove"><i class="fas fa-trash"></i> Remove</button></td>
                                </tr>

                                <tr>
                                    <td>01: Pig Shed 1 <input type="hidden" name="fdd_shed_id[]" value="3"></td>
                                    <td>3: PS1-3 <input type="hidden" name="fdd_batch_id[]" value="3"></td>
                                    <td>34 <input type="hidden" name="fdd_need_quantity[]" value="34"></td>
                                    <td><input type="text" name="fdd_distributed_quantity[]" class="form-control distributed_quantity_sum input__number" required=""></td>
                                    <td><input type="text" name="fdd_description" class="form-control"></td>
                                    <td><button type="button" class="btn btn-danger remove"><i class="fas fa-trash"></i> Remove</button></td>
                                </tr>
                            </tbody>
                        </table>
                        <div id="invalidInfo" class="text-center"></div>
                        <div class="row">
                            <div class="col-sm-8"></div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="exampleInputEmail1"> Distributed Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="fdd_date"  placeholder="" autocomplete="off" required="">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="fdd_fd_id" id="food_id" value="8">
                        <section class="text-right">
                            <button type="submit" name="submit" class="btn btn-info submit_button" id="submitButton">Submit</button>
                        </section>
                    </form>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
