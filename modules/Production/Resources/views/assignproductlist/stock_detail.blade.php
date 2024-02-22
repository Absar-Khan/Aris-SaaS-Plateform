@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection
<style>
    .custom-card {
        background-color: #f0cfcf !important;
        border: 1px solid #ccc;

    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container mt-4">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <td>
                            <h3>Product Stock Details</h3>
                        </td>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light table-header">
                            <tr>
                                <th>Production Date</th>
                                <th>Shed</th>
                                <th>Batch</th>
                                <th>Production Quantity</th>
                                <th>Note</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($stock as $item)
                                <tr>
                                    <td>{{ $item->date }}</td>
                                    <td>{{ $item->assignproduct->shedassign->shed->title }}</td>
                                    <td>{{ $item->assignproduct->shedassign->batch_title }}</td>
                                    <td>{{ $item->production_quantity }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>
                                        <a class="btn btn-primary btn-sm text-white" href="{{route('productionlist.editstockdetail',['stock_id' => $item->id, 'assign_id' => $assign->id])}}">
                                            <i class="fa fa-edit"></i>
                                            Edit</a>
                                        <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal_{{ $item->id }}">
                                            <i class="fa fa-trash"></i>
                                            Delete</a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="confirmDeleteModal_{{ $item->id }}" tabindex="-1"
                                    aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('productionlist.deletedetail', $item->id) }}" method="POST">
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
                <div class="card-footer py-4">
                    <nav class="d-flex justify-content-end" aria-label="...">
                        <nav>
                            <ul class="pagination">

                                <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                    <span class="page-link" aria-hidden="true">‹</span>
                                </li>

                                <li class="page-item active" aria-current="page"><span class="page-link">1</span>
                                </li>
                                <li class="page-item"><a class="page-link"
                                        href="http://agris.test/expenses/expenses?page=2">2</a></li>


                                <li class="page-item">
                                    <a class="page-link" href="http://agris.test/expenses/expenses?page=2" rel="next"
                                        aria-label="pagination.next">›</a>
                                </li>
                            </ul>
                        </nav>

                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection
