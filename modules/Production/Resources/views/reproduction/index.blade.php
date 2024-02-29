@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Reproduction') }}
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
                                <h3 class="mb-0">Reproduction Lists</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('reproduction.create') }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus-circle"></i>Add New Reproduction</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Reproduction Date</th>
                                    <th>LiveStock</th>
                                    <th>LiveStock Variant</th>
                                    <th>Reproduction Shed</th>
                                    <th>Reproduction Batch</th>
                                    <th>Reproduction Quantity (Pcs)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($reproduction)
                                    @foreach ($reproduction as $item)
                                        <tr>
                                            <td>{{ $item->birth_date }}</td>
                                            <td>{{ optional($item->livestockvariant->livestock)->name }}</td>
                                            <td>{{ optional($item->livestockvariant)->title }}</td>
                                            <td>{{ optional($item->shedassign->shed)->title }}</td>
                                            <td>{{ optional($item->shedassign)->batch_title }}</td>
                                            <td>{{ $item->birth_quantity }}</td>
                                            <td>
                                                <a class="btn btn-success btn-sm"
                                                    href="{{ route('reproduction.show', $item->id) }}">
                                                    <i class="fas fa-eye"></i>
                                                    View</a>
                                                <a class="btn btn-warning btn-sm"
                                                    href="{{ route('reproduction.edit', $item->id) }}">
                                                    <i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $item->id }}">
                                                    <i class="fas fa-trash"></i>
                                                    Delete</a>
                                            </td>

                                        </tr>

                                        <div class="modal fade" id="confirmDeleteModal_{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('reproduction.destroy', $item->id) }}"
                                                    method="POST">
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

        <footer class="footer">
            <div class="row align-items-center justify-content-xl-between">
            </div>
        </footer>
    </div>
@endsection
