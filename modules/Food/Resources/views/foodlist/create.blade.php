@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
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
                                <h3 class="mb-0">FoodList</h3>
                            </div>

                        </div>
                        <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#EditUnitModal">Add New
                            Food</button>
                        <button class="btn btn-secondary mt-3">View Stock</button>
                        <a href="{{ route('setting.unit.create') }}"><button class="btn btn-success mt-3">Product Unit
                                Setup</button></a>
                    </div>

                    <div class="col-12">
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
                                <th>Purchase Unit</th>
                                <th>Assigned Batch</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse($foods as $food)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $food->name }}</td>
                                    <td>{{ $food->packet }}</td>
                                    <td>{{ $food->batch }}</td>
                                    <td>
                                        <button class="btn btn-secondary" data-toggle="modal"
                                            data-target="#EditFoodModal_{{ $food->id }}">Edit</button>
                                        <button class="btn btn-danger" data-toggle="modal"
                                            data-target="#DeleteFoodModal_{{ $food->id }}">Delete</button>
                                        <button class="btn btn-success" data-toggle="modal"
                                            data-target="#BatchFoodModal_{{ $food->id }}">Assign Batch</button>
                                        <a href="{{ route('food.view', $food->id) }}"><button class="btn btn-primary">Food
                                                Details</button></a>
                                    </td>
                                </tr>
                                <div class="modal fade" id="DeleteFoodModal_{{ $food->id }}" tabindex="-1"
                                    aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('food.delete', $food->id) }}" method="POST">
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
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-group" style="position: relative; z-index: 1051;">
                                                                <label for="foodUnit">Shed:</label><br>
                                                                <select class="form-control" name="shed" id="shed" style="width:225px;">
                                                                    @forelse($sheds as $shed)
                                                                        <option value="{{ $shed->id }}">{{ $shed->title }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                        </div>
<div class="col-6">
                                                            <div class="form-group" style="position: relative; z-index: 1051;">
                                                                <label for="foodUnit">Batch:</label><br>
                                                                <select class="form-control" name="batch" id="batch" style="width:225px;">
                                                                    <!-- Options will be populated dynamically using AJAX -->
                                                                </select>
                                                            </div>
                                                    </div>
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
                                <div class="modal fade" id="EditUnitModal" tabindex="-1" role="dialog"
                                    aria-labelledby="AddUnitModalLabel" aria-hidden="true">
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
                                                <form action="{{ route('food.store') }}" method="post">
                                                    @csrf

                                                    <div class="form-group">
                                                        <label for="livestockName">Food Name:</label>
                                                        <input type="text" class="form-control" name="name"
                                                            id="livestockName" placeholder="Enter Name" value="">
                                                    </div>

                                                    <div class="form-group" style="position: relative; z-index: 1051;">
                                                        <label for="foodUnit">Units:</label><br>
                                                        <select class="form-control" name="packet" id="foodUnit"
                                                            style="width:450px;">
                                                            @foreach ($purchase as $key)
                                                                <option>{{ $key->name }}</option>
                                                            @endforeach

                                                        </select>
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
                                <div class="modal fade" id="EditFoodModal_{{ $food->id }}" tabindex="-1"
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
                                                <form action="{{ route('food.update', $food->id) }}" method="post">
                                                    @csrf
                                                    @method('put')
                                                    <div class="form-group">
                                                        <label for="livestockName">Food Name:</label>
                                                        <input type="text" class="form-control" name="name"
                                                            id="livestockName" placeholder="Enter Name"
                                                            value="{{ $food->name }}">
                                                    </div>

                                                    <div class="form-group" style="position: relative; z-index: 1051;">
                                                        <label for="foodUnit">Units:</label><br>
                                                        <select class="form-control" name="packet"
                                                            value="{{ $food->packet }}" id="foodUnit"
                                                            style="width:450px;">
                                                            <option>KG</option>
                                                            <option>ML</option>
                                                            <option>MG</option>
                                                            <option>Packet</option>
                                                        </select>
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
    <script>
        // When Shed dropdown value changes
        $('#shed').change(function() {
            var shedId = $(this).val();

            // Make an AJAX request to fetch batches for the selected shed
            $.ajax({
                type: 'GET',
                url: '/get-batches/' + shedId, // Replace with your Laravel route
                success: function(data) {
                    // Clear existing options in Batch dropdown
                    $('#batch').empty();

                    // Populate Batch dropdown with new options
                    $.each(data, function(key, value) {
                        $('#batch').append('<option value="' + key + '">' + value + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    </script>
@endsection
