use Modules\Staff\Models\Staff;
@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection
<style>
    .custom-bg-light {
        background-color: rgba(240, 240, 240, 0.5); /* Adjust the RGB values and opacity as needed */
        border-radius: 8px; /* Adjust the border-radius as needed */
    }
</style>
@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <h3 class="mb-0">Staff Payment List</h3>
                            </div>
                            <div class="col-xl-4 col-lg-6 mt-2 offset-md-4">
                                <div class="card card-stats mb-4 mb-xl-0 ">
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">Total Paid Amount</h5>
                                                <span class="h2 font-weight-bold mb-0">$ {{ $total }}</span>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>S.No</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Total Payment Amount</th>
                                    <th>Last Payment Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff as $staf)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $staf?->staff->name }}</td>
                                    <td>{{ $staf?->staff->phone }}</td>
                                    <td>{{ $staf?->recieve_amount }}</td>
                                    @php
                                       $latestPaymentDate = $staf->where('id', $staf?->staff->id)->max('date');
                                    @endphp
                                    <td>{{  $latestPaymentDate }}</td>
                                        <td>
                                            <a href="{{ route('staff.payment.show', $staf->staff->id) }}"
                                                class="btn btn-primary btn-sm">Payment Report</a>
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
                                        <a class="page-link" href="http://agris.test/expenses/expenses?page=2"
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
