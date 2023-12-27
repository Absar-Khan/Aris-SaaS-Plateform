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
                            <h3 class="mb-0">Staff management</h3>
                        </div>

                        <div class="col-4 text-right">
                            <a href="{{route('staff.create')}}" class="btn btn-sm btn-primary">Add new Staff</a>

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
                                <th>Receivable Amount</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($stf as $staff)
                            <tr>
                                <td>{{$staff->name}}</td>
                                <td>{{$staff->email}}</td>
                                <td>{{$staff->phone}}</td>
                                <td>{{$staff->address}}</td>
                                <td>{{$staff->receivable_amount}}</td>
                                <td>{{$staff->description}}</td>
                                <td><img  height="50px" width="50px" src="/StaffPhotos/{{$staff->image}}"></td>

                                <td>
                                    <a href="{{route('staff.edit',$staff->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="{{route('staff.destroy',$staff->id)}}"
                                        class="btn btn-danger btn-sm">Delete</a>
                                    <a href="{{route('staff.show',$staff->id)}}" class="btn btn-primary btn-sm">Payment</a>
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

                                <li class="page-item disabled" aria-disabled="true" aria-label="pagination.previous">
                                    <span class="page-link" aria-hidden="true">‹</span>
                                </li>





                                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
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

    <footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
        </div>
    </footer>
</div>
@endsection