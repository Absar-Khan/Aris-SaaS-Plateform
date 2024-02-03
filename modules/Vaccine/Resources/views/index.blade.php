@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('Vaccine List') }}
@endsection

<style>
    .bg-success-light {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .btn-danger {
        color: white;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
        <div class="row mb-4">
            <div class="col">
                <div class="row">
                    <div class="col-xl-12 mb-4">
                        <a href="#" class="btn btn-secondary" data-toggle="modal" data-target="#addVacinekModal"><i
                                class="fas fa-plus-circle"></i>
                            Add New Vaccine
                        </a>
                        <button class="btn btn-light"><i class="fa fa-calendar"></i>Vaccination Schedule</button>
                        <a href="{{ route('vaccine.routing.index') }}">
                            <button class="btn btn-warning"><i class="fas fa-spray-can"></i>Vaccine Routing</button>
                        </a>
                        <a href="{{ route('setting.unit.create') }}">
                            <button class="btn btn-success"><i class="fa fa-balance-scale"></i>Product Unit Setup</button>
                        </a>
                        <button class="btn btn-info"><i class="fas fa-eye"></i>View Used Vaccine</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Vaccine List</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Vaccine ID</th>
                                    <th>Vaccine Name</th>
                                    <th>Vaccine Unit</th>
                                    <th>Total Purchased</th>
                                    <th>Total Used</th>
                                    <th>Wasted</th>
                                    <th>In Stock</th>
                                    <th>Assigned batch Quantity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (isset($vaccines))
                                    @foreach ($vaccines as $index => $vaccine)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $vaccine->id }}</td>
                                            <td>{{ $vaccine->name }}</td>
                                            <td>{{ $vaccine->unit->name }}</td>
                                            <td>20</td>
                                            <td>15</td>
                                            <td>10</td>
                                            <td>5</td>
                                            <td>1</td>
                                            <td>
                                                <button class="btn btn-info btn-sm btn-addvariant"
                                                    data-id="{{ $vaccine->id }}">View Details</button>
                                                <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#EditShedModal_{{ $vaccine->id }}">Edit</a>

                                                <!-- Edit Shed Modal -->
                                                <div class="modal fade" id="EditShedModal_{{ $vaccine->id }}"
                                                    tabindex="-1" role="dialog" aria-labelledby="EditShedModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="EditShedModalLabel">Update
                                                                    Vaccine</h5>
                                                                <button type="button" class="close"
                                                                    data-bs-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="{{ route('vaccine.update', $vaccine->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    <div class="form-group">
                                                                        <label for="vaccineName">Name <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                            name="name" id="vaccineName"
                                                                            placeholder="Enter Title"
                                                                            value="{{ $vaccine->name }}">
                                                                    </div>

                                                                    <select class="form-select noselecttwo" name="unit_id"
                                                                        id="vaccineEditName" aria-label="units"
                                                                        style="width: 450px;">
                                                                        <option value="">Select</option>
                                                                        @foreach ($units as $unit)
                                                                            <option value="{{ $unit->id }}"
                                                                                {{ $vaccine->unit_id == $unit->id ? 'selected' : '' }}>
                                                                                {{ $unit->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>

                                                                    <div class="form-group mt-3">
                                                                        <label for="vaccineDescription">Description <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea class="form-control" id="vaccineDescription" name="description" placeholder="Enter Note">{{ $vaccine->description }}</textarea>
                                                                    </div>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Update</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                                @if (!empty($vaccine->total_assigned_quantity))
                                                    <button class="btn btn-light btn-sm" disabled>Delete</button>
                                                @else
                                                    <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal_{{ $vaccine->id }}">Delete</a>
                                                @endif

                                                <!-- Confirm Delete Modal -->
                                                <div class="modal fade" id="confirmDeleteModal_{{ $vaccine->id }}"
                                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('vaccine.destroy', $vaccine->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                                        Confirm Delete
                                                                    </h5>
                                                                    <button type="button" class="close"
                                                                        data-bs-dismiss="modal" aria-label="Close">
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
                                                                    <button type="submit"
                                                                        class="btn btn-danger">Delete</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>


                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shed Modal -->
    <div class="modal fade" id="addVacinekModal" tabindex="-1" role="dialog" aria-labelledby="addVacinekModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVacinekModalLabel">Add new Vaccine</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('vaccine.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="vaccineName">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="vaccineName"
                                placeholder="Enter Title">
                        </div>
                        <label for="vaccineName">Vaccine Purchase And Distribute Unit <span
                                class="text-danger">*</span></label>
                        <select class="form-select noselecttwo shed-select" name="unit_id" aria-label="units"
                            style="width: 450px;">
                            <option value="">
                                Select</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-group mt-3">
                            <label for="vaccineDescription">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="vaccineDescription" name="description" placeholder="Enter Note"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection
