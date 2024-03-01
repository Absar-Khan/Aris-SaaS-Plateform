@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Supplier') }}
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
                                <h3 class="mb-0">Supplier Lists</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('supplier.create') }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus-circle"></i> Add New Supplier</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($sp))
                                    @foreach ($sp as $sup)
                                        <tr>
                                            <td>{{ $sup->name }}</td>
                                            <td>{{ $sup->email }}</td>
                                            <td>{{ $sup->phone }}</td>
                                            <td>{{ $sup->address }}</td>
                                            <td>{{ $sup->description }}</td>
                                            <td><img height="70px" width="70px" src="/Photos/{{ $sup->image }}"></td>

                                            <td>
                                                <a href="{{ route('supplier.edit', $sup->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>Edit</a>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $sup->id }}">
                                                    <i class="fas fa-trash"></i>Delete</a>
                                                <a href="{{ route('supplier.ledger.index', $sup->id) }}"
                                                    class="btn btn-info btn-sm">
                                                    <i class="fas fa-briefcase"></i> Ledger</a>
                                            </td>

                                            <div class="modal fade" id="confirmDeleteModal_{{ $sup->id }}"
                                                tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('supplier.destroy', $sup->id) }}"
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

        <footer class="footer">
            <div class="row align-items-center justify-content-xl-between">
            </div>
        </footer>
    </div>
@endsection
