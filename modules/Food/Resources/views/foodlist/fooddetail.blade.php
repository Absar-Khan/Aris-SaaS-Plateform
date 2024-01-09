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
                    <div class="card-header border-0 text-center">
                        <div class="row align-items-center">
                            <div class="col-8 ">

                            </div>
                        </div>
                        <h3 class="mb-0">Food Details</h3>
                    </div>
                    <div class="card">
                        <div class="card-body">

                            <!-- First Row -->
                            <div class="row">
                                <div class="col-6">
                                    <strong>Food Name</strong><span class="ml-3">{{ $foods->name }}</span>
                                </div>
                                <div class="col-6">
                                    <strong>Food Purchased</strong><span class="ml-3"></span>
                                </div>
                            </div>

                            <!-- Second Row -->
                            <div class="row">
                                <div class="col-6">
                                    <strong>Note</strong><span class="ml-3">{{ $foods->name }}</span>
                                </div>
                                <div class="col-6">
                                    <strong>Food Distributed</strong><span class="ml-3"></span>
                                </div>
                            </div>

                            <!-- Third Row -->
                            <div class="row">
                                <div class="col-6">
                                    <strong>Purchased Unit</strong><span class="ml-3">{{ $foods->packet }}</span>
                                </div>
                                <div class="col-6">
                                    <strong>Total Wasted</strong><span class="ml-3"></span>
                                </div>
                            </div>

                            <!-- Fourth Row -->
                            <div class="row">
                                <div class="col-6">
                                    <strong> </strong><span></span>
                                </div>
                                <div class="col-6">
                                    <strong>In Stock</strong><span class="ml-3"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                    {{-- </div> --}}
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
                                <th>Shed</th>
                                <th>Batch</th>
                                <th>Everyday Demand</th>
                                <th>Discription</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($batch as $food)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $food->shed_id }}</td>
                                    <td>{{ $food->batch }}</td>
                                    <td>{{ $food->demand }}</td>
                                    <td>{{ $food->description }}</td>
                                    <td>
                                        <button class="btn btn-secondary" data-toggle="modal"
                                            data-target="#EditFoodModal_{{ $food->id }}">Edit</button>
                                        <button class="btn btn-danger" data-toggle="modal"
                                            data-target="#DeleteFoodModal_{{ $food->id }}">Delete</button>
                                    </td>
                                </tr>
                                <div class="modal fade" id="EditFoodModal_{{ $food->id }}" tabindex="-1"
                                    role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="AddUnitModalLabel">Edit Food</h5>
                                                <button type="button" class="close" data-bs-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('food.detail.update', $food->id) }}" method="post">
                                                    @csrf
                                                    @method('put')
                                                    <div class="form-group">
                                                        <label for="livestockName">Everyday Demand:</label>
                                                        <input type="text" class="form-control" name="demand"
                                                            id="livestockName" placeholder="Demand"
                                                            value="{{ $food->demand }}">
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-group"
                                                                style="position: relative; z-index: 1051;">
                                                                <label for="foodUnit">Shed:</label><br>
                                                                <select class="form-control" name="shed" id="foodUnit"
                                                                    style="width:225px;">
                                                                @foreach ($shed as $sheds)
                                                                <option>{{ $sheds->title }}</option>
                                                                @endforeach


                                                                    {{-- <option>ML</option>
                                                                    <option>MG</option>
                                                                    <option>Packet</option> --}}
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group" style="position: relative; z-index: 1051;">
                                                            <label for="foodUnit">Batch:</label><br>
                                                            <select class="form-control" name="batch" id="foodUnit"
                                                                style="width:225px;">
                                                                <option>1</option>
                                                                <option>2</option>
                                                                <option>3</option>
                                                                <option>4</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="livestockDescription">Description:</label>
                                                        <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description">{{ $food->description }}</textarea>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary">Save</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="DeleteFoodModal_{{ $food->id }}" tabindex="-1"
                                    aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('food.detail.delete', $food->id) }}" method="POST">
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
                                                        data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                            @endforelse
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
@endsection
