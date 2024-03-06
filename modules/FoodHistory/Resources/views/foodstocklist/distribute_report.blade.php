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
                                    <th>SL.No.</th>
                                    <th>Actions</th>
                                    <th>Distribute Date</th>
                                    <th>Shed</th>
                                    <th>Batch</th>
                                    <th>To be delivered</th>
                                    <th>Distribute Quantity</th>
                                    <th>Distcription</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $prevDate = null;
                                @endphp

                                @foreach ($distribute as $index => $item)
                                    <tr>
                                        @if ($item->distribute_date != $prevDate)
                                            <td rowspan="{{ $distribute->where('distribute_date', $item->distribute_date)->count() }}">
                                                {{ $index + 1 }}
                                            </td>
                                            <td rowspan="{{ $distribute->where('distribute_date', $item->distribute_date)->count() }}">
                                                {{-- Actions --}}
                                                <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $item->foodlist_id }}">
                                                    <i class="fas fa-trash"></i>
                                                    Delete
                                                </a>
                                            </td>
                                            <div class="modal fade" id="confirmDeleteModal_{{ $item->foodlist_id }}"
                                                tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('stock.distribute.destroy', $item->foodlist_id) }}"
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
                                            <td rowspan="{{ $distribute->where('distribute_date', $item->distribute_date)->count() }}">
                                                {{ $item->distribute_date }}
                                            </td>
                                        @endif

                                        <td>{{ optional($item->assignbatch->shedassign->shed)->title }}</td>
                                        <td>{{ optional($item->assignbatch->shedassign)->batch_title }}</td>
                                        <td>{{ optional($item->assignbatch)->demand }}</td>
                                        <td>{{ $item->distribute_quantity }}</td>
                                        <td>{{ $item->note }}</td>
                                    </tr>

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
