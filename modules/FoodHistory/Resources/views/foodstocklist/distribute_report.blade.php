@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Food') }}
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
                                <h3 class="mb-0">Food Distribute Report</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a class="btn btn-info btn-sm" href="{{ route('stock.index') }}">
                                    Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Distribute Date</th>
                                    <th>Shed</th>
                                    <th>Batch</th>
                                    <th>To be delivered</th>
                                    <th>Distribute Quantity</th>
                                    <th>Distcription</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $prevDate = null;
                                @endphp

                                @foreach ($distribute as $item)
                                    <tr>
                                        @if ($item->distribute_date != $prevDate)
                                            <td
                                                rowspan="{{ $distribute->where('distribute_date', $item->distribute_date)->count() }}">
                                                {{ $item->distribute_date }}
                                            </td>
                                        @endif
                                        <td>{{ optional($item->assignbatch->shedassign->shed)->title }}</td>
                                        <td>{{ optional($item->assignbatch->shedassign)->batch_title }}</td>
                                        <td>{{ optional($item->assignbatch)->demand }}</td>
                                        <td>{{ $item->distribute_quantity }}</td>
                                        <td>{{ $item->note }}</td>
                                        <td>
                                            <a class="btn btn-warning btn-sm"
                                                href="{{ route('stock.editreport', $item->id) }}">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal_">
                                                <i class="fas fa-trash"></i>
                                                Delete
                                            </a>
                                        </td>
                                    </tr>

                                    @if ($item->distribute_date != $prevDate)
                                        <div class="modal fade" id="confirmDeleteModal_" tabindex="-1"
                                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <!-- Your modal content goes here -->
                                        </div>
                                    @endif

                                    @php
                                        $prevDate = $item->distribute_date;
                                    @endphp
                                @endforeach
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
