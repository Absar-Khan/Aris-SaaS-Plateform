@extends('layouts.app', ['title' => __('Shed | Livestock')])

@section('admin_title')
    {{ __('Shed Lists') }}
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
        <div class="row mb-4">
            <div class="col">
                <!-- Order Cards -->
                <div class="row">
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 mb-4">
                        <div class="card card-stats mb-4 mb-xl-0">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5 class="card-title text-uppercase text-muted mb-0">Orders ( 30 days )</h5>
                                        <span class="h2 font-weight-bold mb-0">0</span>
                                    </div>
                                    <div class="col-auto">
                                        <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <h3 class="mb-0">Sheds List</h3>
                            </div>

                            <div class="col-6 text-right">
                                <a href="#" class="btn btn-sm btn-primary" data-toggle="modal"
                                    data-target="#ShedModal">
                                    Add new Shed
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Shed No</th>
                                    <th>Shed Title</th>
                                    <th>Total Assigned (P)</th>
                                    <th>Sold (P)</th>
                                    <th>Death (P)</th>
                                    <th>In stock (P)</th>
                                    <th>Batch Running</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if (isset($shed_assigns))
                                    @foreach ($sheds as $index => $shed)
                                        <tr class="{{ $index % 2 == 0 ? 'even' : 'odd' }}">
                                            <td class="table_text_middle">{{ $index + 1 }}</td>
                                            <td class="table_text_middle">{{ $shed->sh_no }}</td>
                                            <td class="table_text_middle">{{ $shed->title }}</td>
                                            <td class="table_text_middle">
                                                {{ $shed->total_assigned_quantity ?? '' }}
                                            </td>
                                            <td class="table_text_middle">
                                                {{ $shed->total_sale_quantity ?? '' }}
                                            </td>
                                            <td class="table_text_middle">
                                                {{ $shed->total_death_quantity ?? '' }}
                                            </td>
                                            <td class="table_text_middle">
                                                {{ $shed->total_instock_quantity ?? '' }}
                                            </td>
                                            <td class="table_text_middle">
                                                @if ($shed->shed_count > 0)
                                                    <span class="button bg-success-light">
                                                        {{ $shed->shed_count }}
                                                    </span>
                                                @else
                                                <button class="btn btn-info btn-sm btn-addvariant"
                                                data-id="{{ $shed->id }}">View Details</button>
                                            <a href="#" class="btn btn-warning btn-sm" data-toggle="modal"
                                                data-target="#EditShedModal_{{ $shed->id }}">Edit</a>

                                                    <!-- Edit Shed Modal -->
                                                    <div class="modal fade" id="EditShedModal_{{ $shed->id }}"
                                                        tabindex="-1" role="dialog" aria-labelledby="EditShedModalLabel"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="EditShedModalLabel">Update
                                                                        Shed
                                                                    </h5>
                                                                    <button type="button" class="close"
                                                                        data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form
                                                                        action="{{ route('shed.update', $shed->id) }}"
                                                                        method="post">
                                                                        @csrf
                                                                        <div class="form-group">
                                                                            <label for="livestockName">Shed Title:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="title" id="shedTitle"
                                                                                placeholder="Enter Title"
                                                                                value="{{ $shed->title }}">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="livestockName">Shed No:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="shed_no" id="shedNo"
                                                                                placeholder="Enter No"
                                                                                value="{{ $shed->sh_no }}">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label
                                                                                for="livestockDescription">Description:</label>
                                                                            <textarea class="form-control" id="shedDescription" name="description" placeholder="Enter Description">{{ $shed->description }}</textarea>
                                                                        </div>
                                                                        <button type="submit"
                                                                            class="btn btn-primary">Update
                                                                            Shed</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    @if (!empty($shed->total_assigned_quantity))
                                                        <button class="btn btn-light btn-sm" disabled>Delete</button>
                                                    @else
                                                    <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal_{{ $shed->id }}">Delete</a>
                                                    @endif

                                                    <!-- Confirm Delete Modal -->
                                                    <div class="modal fade" id="confirmDeleteModal_{{ $shed->id }}"
                                                        tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <form action="{{ route('shed.destroy', $shed->id) }}"
                                                                method="POST">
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
                                                @endif
                                            </td>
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
    <div class="modal fade" id="ShedModal" tabindex="-1" role="dialog" aria-labelledby="ShedModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ShedModalLabel">Add new Shed</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('shed.store') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="livestockName">Shed Title:</label>
                            <input type="text" class="form-control" name="title" id="shedTitle"
                                placeholder="Enter Title">
                        </div>
                        <div class="form-group">
                            <label for="livestockName">Shed No:</label>
                            <input type="text" class="form-control" name="shed_no" id="shedNo"
                                placeholder="Enter No">
                        </div>
                        <div class="form-group">
                            <label for="livestockDescription">Description:</label>
                            <textarea class="form-control" id="shedDescription" name="description" placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Shed</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection
