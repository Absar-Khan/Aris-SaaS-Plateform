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
                                <h3 class="mb-0">Database Backup</h3>
                            </div>

                        </div>
                        <button class="btn btn-primary mt-3">Database Backup</button>
                    </div>

                    <div class="col-12">
                    </div>
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                        </div>
                        <thead class="thead-light">
                            <tr>
                                <th>Sl.No.</th>
                                <th>Unit Name</th>
                                <th>Note</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Test</td>
                                <td>Test</td>
                                <td>Test</td>
                                <td>
                                    <button class="btn btn-primary">Download</button>
                                    <button class="btn btn-danger">Delete</button>
                                </td>

                            </tr>
                         {{-- @forelse($units as $unit) --}}
                         <tr>
                            {{-- <td>{{$loop->iteration}}</td>
                            <td>{{$unit->name}}</td>
                            <td>{{$unit->description}}</td> --}}
                         {{-- <td>
                            <a href=""
                             class="btn btn-secondary btn-sm" data-toggle="modal"
                             data-target="#EditUnitModal_{{ $unit->id }}">Edit</a>
                             <a href=""
                             class="btn btn-danger btn-sm" data-toggle="modal"
                             data-target="#DeleteUnitModal_{{ $unit->id }}">Delete</a>
                        </td> --}}
                        </tr>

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
