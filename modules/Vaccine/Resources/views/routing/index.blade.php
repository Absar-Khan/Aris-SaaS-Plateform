@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('Vaccine Routing List') }}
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

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Vaccine Routing List</h3>
                            </div>
                            <div class="col-6 text-right">
                                <a href="#" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addVacinekModal"><i
                                    class="fas fa-plus-circle"></i>
                                Add New Routing
                            </a>
                            <a href="{{ route('vaccine.index') }}"><button class="btn btn-sm btn-info"><i class="fa fa-eye"></i>Vaccine
                                List</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Route Name</th>
                                    <th>Note</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (isset($vaccineRoutings))
                                    @foreach ($vaccineRoutings as $index => $routing)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $routing->name }}</td>
                                            <td>{{ $routing->description }}</td>
                                            <td>
                                                <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                                    data-target="#EditVaccineRoutingModal_{{ $routing->id }}">Edit</a>

                                                <!-- Edit Shed Modal -->
                                                <div class="modal fade" id="EditVaccineRoutingModal_{{ $routing->id }}"
                                                    tabindex="-1" role="dialog"
                                                    aria-labelledby="EditVaccineRoutingModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="EditVaccineRoutingModalLabel">
                                                                    Edit Vaccine Route</h5>
                                                                <button type="button" class="close"
                                                                    data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form
                                                                    action="{{ route('vaccine.routing.update', $routing->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    <div class="form-group">
                                                                        <label for="vaccineName">Name <span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                            name="name" id="vaccineName"
                                                                            placeholder="Enter Title"
                                                                            value="{{ $routing->name }}">
                                                                    </div>

                                                                    <div class="form-group mt-3">
                                                                        <label for="vaccineDescription">Description <span
                                                                                class="text-danger">*</span></label>
                                                                        <textarea class="form-control" id="vaccineDescription" name="description" placeholder="Enter Note">{{ $routing->description }}</textarea>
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
                                                        data-bs-target="#confirmDeleteModal_{{ $routing->id }}">Delete</a>
                                                @endif

                                                <!-- Confirm Delete Modal -->
                                                <div class="modal fade" id="confirmDeleteModal_{{ $routing->id }}"
                                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('vaccine.routing.destroy', $routing->id) }}"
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
                    <h5 class="modal-title" id="addVacinekModalLabel">Add Vaccine Route</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('vaccine.routing.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="vaccineRoutingName">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="vaccineRoutingName"
                                placeholder="Enter Name">
                        </div>
                        <div class="form-group mt-3">
                            <label for="vaccineRoutingDescription">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="vaccineRoutingDescription" name="description" placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection
