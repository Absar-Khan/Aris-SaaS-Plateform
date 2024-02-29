@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

@section('admin_title')
    {{ __('Vaccine Purchase List') }}
@endsection

<style>
    .bg-success-light {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .btn-danger {
        color: white;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Vaccine Purchase List</h3>
                            </div>
                            <div class="col-6 text-right">
                                <a href="{{ route('vaccine.purchase.create') }}"><button class="btn btn-sm btn-primary"><i
                                            class="fas fa-plus-circle"></i> Vaccine Purchase</button></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Purchase Date</th>
                                    <th>Supplier</th>
                                    <th>Total Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (isset($vaccinePurchases))
                                    @foreach ($vaccinePurchases as $index => $purchase)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $purchase->purchased_date }}</td>
                                            <td>{{ optional($purchase->supplier)->name ?? 'N/A' }}</td>
                                            <td>GHS{{ $purchase->total }}</td>
                                            <td>
                                                <a href="{{ route('vaccine.purchase.edit', $purchase->id) }}"
                                                    class="btn btn-warning btn-sm">Edit</a>
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $purchase->id }}">Delete</a>

                                                <!-- Confirm Delete Modal -->
                                                <div class="modal fade" id="confirmDeleteModal_{{ $purchase->id }}"
                                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form
                                                            action="{{ route('vaccine.purchase.destroy', $purchase->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="confirmDeleteModalLabel">
                                                                        Confirm Delete
                                                                    </h5>
                                                                    <button type="button" class="close"
                                                                        data-bs-dismiss="modal" aria-label="Close">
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
                                                                    <button type="submit"
                                                                        class="btn btn-danger">Delete</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Shed Modal -->
    <div class="modal fade" id="addVacinekModal" tabindex="-1" role="dialog" aria-labelledby="addVacinekModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addVacinekModalLabel">Add Vaccine Route</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('vaccine.routing.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="vaccineRoutingName">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" id="vaccineRoutingName"
                                placeholder="Enter Name">
                        </div>
                        <div class="form-group mt-3">
                            <label for="vaccineRoutingDescription">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="vaccineRoutingDescription" name="description" placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection
