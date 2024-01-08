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
                                    <h3 class="mb-0">Supplier management</h3>
                                </div>

                                <div class="col-4 text-right">
                                    <a href="{{ route('supplier.create')}}"
                                        class="btn btn-sm btn-primary">Add new Supplier</a>

                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                        </div>

                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Desription</th>
                                        <th>Image</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sp as $sup)
                                    <tr>

                                        <td>{{$sup->name}}</td>

                                        <td>{{$sup->email}}</td>

                                        <td>{{$sup->phone}}</td>

                                        <td>{{$sup->address}}</td>

                                        <td>{{$sup->description}}</td>
                                        <td><img height="100px" width="100px" src="/photos/{{$sup->image}}"></td>

                                        <td>
                                            <a href="{{route('supplier.edit',$sup->id)}}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <a href="{{route('supplier.destroy',$sup->id)}}"
                                                class="btn btn-danger btn-sm">Delete</a>
                                                <a href="{{route('supplier.ledger.index',$sup->id)}}"
                                                    class="btn btn-primary btn-sm">Ledger</a>
                                        </td>
                                    </tr>
                                   @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer py-4">
                            <nav class="d-flex justify-content-end" aria-label="...">
                                <nav>
                                    <ul class="pagination">

                                        <li class="page-item disabled" aria-disabled="true"
                                            aria-label="pagination.previous">
                                            <span class="page-link" aria-hidden="true">‹</span>
                                        </li>





                                        <li class="page-item active" aria-current="page"><span
                                                class="page-link">1</span></li>
                                        <li class="page-item"><a class="page-link"
                                                href="http://localhost:8000/expenses/expenses?page=2">2</a></li>


                                        <li class="page-item">
                                            <a class="page-link" href="http://localhost:8000/expenses/expenses?page=2"
                                                rel="next" aria-label="pagination.next">›</a>
                                        </li>
                                    </ul>
                                </nav>

                            </nav>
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
