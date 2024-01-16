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

        <div class="col">
            <div class="card custom-card"> <!-- Add the custom-card class -->
                <div class="card-body">
                    <h3 class="card-title">Product Information</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Product Name</th>
                                <th scope="col">Product Category</th>
                                <th scope="col">Shed</th>
                                <th scope="col">Batch</th>
                                <th scope="col">Production Unit</th>
                                <th scope="col">Selling Price</th>
                                <th scope="col">Note</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>{{ $stock->assignproduct->product->name }}</td>
                                <td>{{ $stock->assignproduct->product->productioncategory->name }}</td>
                                <td>{{ $stock->assignproduct->shedassign->shed->title }}</td>
                                <td>{{ $stock->assignproduct->shedassign->batch_title }}</td>
                                <td>{{ $stock->assignproduct->product->unit->name }}</td>
                                <td>{{ $stock->assignproduct->product->selling_price }}</td>
                                <td>{{ $stock->assignproduct->product->description }}</td>
                            </tr>


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header border-0">
                <div class="row align-items-center">

                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class="thead-light">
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

                        <tr>
                          @if(!empty($stock->production_quantity))

                                <td>{{$stock->date}}</td>
                                <td>{{$stock->assignproduct->shedassign->shed->title}}</td>
                                <td>{{$stock->assignproduct->shedassign->batch_title}}</td>
                                <td>{{$stock->production_quantity}}</td>
                                <td>{{$stock->description}}</td>
                                <td>
                                    <a class="btn btn-warning btn-sm"
                                        href="#">Edit</a>
                                    <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal_{{$stock->id}}">Delete</a>
                                </td>
                                @else
                                <td>
                                    <p class="text-center">No data availabe in table</p>
                                </td>

                            @endif
                            </tr>

                            <div class="modal fade" id="confirmDeleteModal_{{$stock->id}}" tabindex="-1"
                                aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{route('productionlist.deletedetail',$stock->id)}}" method="POST">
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
