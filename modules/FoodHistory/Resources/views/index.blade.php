@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Food') }}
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
                                <h3 class="mb-0">Food Lists</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="#" class="btn btn-sm btn-primary" data-toggle="modal"
                                    data-target="#FoodModal">
                                    <i class="fas fa-plus-circle"></i>
                                    Add new Food
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Food Name</th>
                                    <th>Food Unit</th>
                                    <th>Assign Batch</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($list)
                                    @foreach ($list as $item)
                                        <tr>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ optional($item->unit)->name }}</td>
                                            <td>{{ $item->assignBatchesCount }}</td>
                                            <td>

                                                <a class="btn btn-warning btn-sm"
                                                    href="{{ route('food.edit', $item->id) }}">
                                                    <i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $item->id }}">
                                                    <i class="fas fa-trash"></i>
                                                    Delete</a>
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('food.createbatch', $item->id) }}">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Assign batch</a>
                                                <a class="btn btn-success btn-sm"
                                                    href="{{ route('food.detail', $item->id) }}">
                                                    <i class="fas fa-eye"></i>
                                                    Food detail</a>
                                            </td>

                                        </tr>

                                        <div class="modal fade" id="confirmDeleteModal_{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('food.destroy', $item->id) }}" method="POST">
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
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- !..... Food Add Modal ...! --}}

        <div class="modal fade" id="FoodModal" tabindex="-1" role="dialog" aria-labelledby="livestockModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="livestockModalLabel">Add new Food*</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('food.store') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="livestockName">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="livestockName"
                                    placeholder="Enter Food Name">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="reference">Food Purchase and Distribute Unit <span
                                        class="text-danger">*</span></label>
                                <select class="form-select noselecttwo shed-select" name="unit_id" style="width: 450px;">
                                    <option value="" selected disabled>Select unit</option>
                                    @foreach ($unit as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="livestockDescription">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Food</button>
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
