@extends('layouts.app', ['title' => __('Settings | Livestock')])

@section('admin_title')
    {{ __('Product Unit') }}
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
                                <h3 class="mb-0">Product Unit Lists</h3>
                            </div>
                            <div class="col-6 text-right">
                                <a href="#" class="btn btn-sm btn-primary" data-toggle="modal"
                                    data-target="#AddUnitModal"><i class="fas fa-plus-circle"></i>
                                    Add New Unit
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
                                    <th>Sl.No.</th>
                                    <th>Unit Name</th>
                                    <th>Note</th>
                                    <th>Options</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($units as $unit)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $unit->name }}</td>
                                        <td>{{ $unit->description }}</td>
                                        <td>
                                            <a href="" class="btn btn-warning btn-sm" data-toggle="modal"
                                                data-target="#EditUnitModal_{{ $unit->id }}">
                                                <i class="fas fa-edit"></i>Edit</a>
                                            <a href="" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#DeleteUnitModal_{{ $unit->id }}">
                                                <i class="fas fa-trash"></i>Delete</a>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="EditUnitModal_{{ $unit->id }}" tabindex="-1"
                                        role="dialog" aria-labelledby="AddUnitModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="AddUnitModalLabel">Update Unit</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('setting.unit.update', $unit->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('put')
                                                        <div class="form-group">
                                                            <label for="livestockName">Name:</label>
                                                            <input type="text" class="form-control" name="name"
                                                                id="livestockName" placeholder="Enter Name"
                                                                value="{{ $unit->name }}">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="livestockDescription">Description:</label>
                                                            <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description">{{ $unit->description }}</textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Update Unit</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal fade" id="DeleteUnitModal_{{ $unit->id }}" tabindex="-1"
                                        aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('setting.unit.delete', $unit->id) }}" method="POST">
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
                                    <div>No Data Found</div>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="AddUnitModal" tabindex="-1" role="dialog" aria-labelledby="AddUnitModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="AddUnitModalLabel">Add new Unit</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('setting.unit.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="livestockName">Name:</label>
                            <input type="text" class="form-control" name="name" id="livestockName"
                                placeholder="Enter Name">
                        </div>
                        <div class="form-group">
                            <label for="livestockDescription">Description:</label>
                            <textarea class="form-control" id="livestockDescription" name="description" placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Unit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection
