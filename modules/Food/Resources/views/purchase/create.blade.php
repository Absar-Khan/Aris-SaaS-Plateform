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
                                <h3 class="mb-0">Food Purchase List</h3>
                            </div>

                        </div>
                        <a href="{{ route('purchase.view') }}"><button class="btn btn-primary mt-3">Add New Purchase</button></a>

                    </div>

                    <div class="col-12">
                    </div>
                    {{-- @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif --}}
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                        </div>
                        <thead class="thead-light">
                            <tr>
                                <th>Sl.No.</th>
                                <th>Purchase Date</th>
                                <th>Supplier</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $supplier)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                <td>{{ $supplier->created_at }}</td>
                                <td>{{ $supplier->supplier->name }}</td>
                                <td>
                                    <button class="btn btn-success">Invoice</button>
                                    <a href="{{ route('purchase.edit',$supplier->id) }}"><button class="btn btn-secondary">Edit</button></a>
                                    <button class="btn btn-danger" data-toggle="modal"
                                    data-target="#DeleteFoodModal_{{ $supplier->id }}">Delete</button>
                                </td>
                                </tr>
                                <div class="modal fade" id="DeleteFoodModal_{{ $supplier->id }}"
                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('purchase.supplier.delete', $supplier->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                        Confirm Delete
                                                    </h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete this
                                                    data?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit"
                                                        class="btn btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty

                            @endforelse
                            {{-- <tr> --}}
                                {{-- <td>{{ $loop->iteration }}</td>
                                <td>{{ $food->name }}</td>
                                <td>{{ $food->packet }}</td>
                                <td>{{ $food->batch }}</td> --}}


                            {{-- </tr> --}}
    {{-- <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script> --}}
@endsection
