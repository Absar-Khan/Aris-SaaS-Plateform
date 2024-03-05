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
                                <h3 class="mb-0">Food Stock Lists</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('stock.create') }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus-circle"></i>
                                    Add new Purchase
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>Food Name</th>
                                    <th>Total Purchase</th>
                                    <th>Distribute</th>
                                    <th>Total Wasted</th>
                                    <th>In Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($food)
                                    @foreach ($food as $item)
                                        <tr>
                                            <td>{{ optional($item->foodlist)->name }}</td>
                                            <td>{{ $item->total_assigned_quantity ?? 0 }}</td>
                                            <td>{{ $item->distributes->sum('distribute_quantity') ?? 0 }}</td>
                                            <td>{{ $item->foodwastes->sum('wasted_quantity') ?? 0 }}</td>
                                            <td>{{ $item->total_assigned_quantity - $item->distributes->sum('distribute_quantity') - $item->foodwastes->sum('wasted_quantity') }}
                                            </td>
                                            <td>

                                                <a class="btn btn-primary btn-sm"
                                                    href="{{ route('stock.distribute', $item->foodlist_id) }}">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Add Distribute Food</a>
                                                <a class="btn btn-warning btn-sm"
                                                    href="{{ route('stock.distributereport', $item->foodlist_id) }}">
                                                    <i class="fas fa-eye"></i>
                                                    Distribute Reports</a>
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('stock.foodwasted', $item->foodlist_id) }}">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Add Wasted Food</a>
                                                <a class="btn btn-success btn-sm"
                                                    href="{{ route('stock.wastedreport', $item->foodlist_id) }}">
                                                    <i class="fas fa-eye"></i>
                                                    Wasted Reports</a>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="confirmDeleteModal_" tabindex="-1"
                                            aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="#" method="POST">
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
                                @endif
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
