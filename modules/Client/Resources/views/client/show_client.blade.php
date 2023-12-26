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
                                <div class="space15">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12">
                                            <div class="new__cards__auto card__box">
                                                <div class="col-xs-3">
                                                    <div class="text-center">
                                                        <p><strong>Basic Information</strong></p>
                                                    </div>
                                                    <table class="table">
                                                        <tbody>
                                                            <tr>
                                                                <td width="40%">
                                                                    <img class="img-square"
                                                                        style="height: 140px; width: 140px; border-radius: 5px;"
                                                                        src="/Images/{{$client->image}}" alt="No img">
                                                                </td>
                                                                <td width="60%">
                                                                    <p><strong>Client Name:</strong>{{$client->name}}
                                                                    </p>
                                                                    <p><strong>E-mail:</strong>{{$client->email}}</p>
                                                                    <p><strong>Phone:</strong>{{$client->phone}}</p>
                                                                    <p><strong>Address:</strong>{{$client->address}}</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

            </div>
            <div class="table-responsive">

                <table class="table align-items-center table-flush">
                    <div class="col-8">
                        <h3 class="mb-0">Client management</h3>
                    </div>
            </div>
            <thead class="thead-light">
                <tr>
                    <th>Name</th>
                    <th>Sale Type</th>
                    <th>Amount</th>
                    <th>Paid By</th>
                    <th>Cheque No</th>
                    <th>Reference</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
             @foreach($cp as $clp)
                <tr>
                    <td>{{$clp->client->name}}</td>
                    <td>{{$clp->sale_type}}</td>
                    <td>{{$clp->recieve_amount}}</td>
                    <td>{{$clp->Paid_by}}</td>
                    <td>{{$clp->checque_no}}</td>
                    <td>{{$clp->reference}}</td>
                    <td>{{$clp->date}}</td>
                    <td>{{$clp->description}}</td>
                    <td>{{$clp->status}}</td>
                 <td>  
                    <a href="{{route('client.clientpayment.create')}}"
                     class="btn btn-primary btn-sm">Add Payment</a>
                </td>
                <td>  
                    <a href="#"
                     class="btn btn-primary btn-sm">Invoice</a>
                </td>
                </tr>
         @endforeach
            </tbody>
            </table>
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
            <footer class="footer">
                <div class="row align-items-center justify-content-xl-between">
                </div>
            </footer>
        </div>
@endsection