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
                            <h3 class="mb-0">Food Purchase List</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a href="{{route('stock.create')}}" class="btn btn-sm btn-primary">
                                Add new Purchase
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th>S.no</th>
                                <th>Purchased Date</th>
                                <th>Supplier Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($food as $item)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$item->purchase_date}}</td>
                                    <td>{{$item->supplier->name}}</td>
                                    <td>
                                        <a class="btn btn-info btn-sm" href="{{route('stock.invoice',$item->id)}}">
                                            <i class="fa fa-file"></i>
                                            invoice</a>
                                        <a class="btn btn-warning btn-sm" href="{{route('stock.edit',$item->id)}}">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal_{{$item->id}}">
                                            <i class="fa fa-trash"></i>
                                            Delete</a>
                                    </td>

                                </tr>

                                <div class="modal fade" id="confirmDeleteModal_{{$item->id}}" tabindex="-1"
                                    aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{route('stock.destroy',$item->id)}}" method="POST">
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
@endsection
