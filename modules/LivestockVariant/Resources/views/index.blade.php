@extends('layouts.app', ['title' => __('Livestock Variant')])

@section('admin_title')
    {{ __('Livestock Variant') }}
@endsection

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

        @if (session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Livestock Variant List</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Title</th>
                                    <th>Purchase Quantity (P)</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($livestock_variants))
                                    @foreach ($livestock_variants as $variant)
                                        <tr>
                                            <td>{{ $variant->id }}</td>
                                            <td>{{ $variant->title }}</td>
                                            <td>2</td>
                                            <td>{{ $variant->description }}</td>

                                            <td>
                                                <button class="btn btn-warning btn-sm btn-edit"
                                                    data-id="{{ $variant->id }}">Edit</button>
                                                <a href="{{ route('livestock-variant.destroy', $variant->id) }}"
                                                    class="btn btn-danger btn-sm">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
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
                                    <li class="page-item active" aria-current="page"><span class="page-link">1</span>
                                    </li>
                                    <li class="page-item"><a class="page-link"
                                            href="http://127.0.0.1:8000/expenses/expenses?page=2">2</a></li>

                                    <li class="page-item">
                                        <a class="page-link" href="http://127.0.0.1:8000/expenses/expenses?page=2"
                                            rel="next" aria-label="pagination.next">›</a>
                                    </li>
                                </ul>
                            </nav>

                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Livestock Modal -->
    <div class="modal fade" id="livestockvariantEditModal" tabindex="-1" role="dialog"
        aria-labelledby="livestockvariantEditModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="livestockvariantEditModalLabel">Edit Livestock Variant</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editLivestockForm" action="{{ route('livestock-variant.update') }}" method="post">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="id" id="livestockvariantEditId">

                        <div class="form-group">
                            <label for="livestockvariantEditTitle">Title:</label>
                            <input type="text" class="form-control" name="title" id="livestockvariantEditTitle"
                                placeholder="Enter Title">
                        </div>
                        <div class="form-group">
                            <label for="livestockvariantEditDescription">Description:</label>
                            <textarea class="form-control" id="livestockvariantEditDescription" name="description"
                                placeholder="Enter Description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Livestock</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    @include('layouts.footers.auth')
@endsection

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        $('.btn-edit').click(function() {
            var livestockvariantId = $(this).data('id');

            $.ajax({
                url: '/livestock-variant/edit/' + livestockvariantId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#livestockvariantEditId').val(data.id);
                    $('#livestockvariantEditTitle').val(data.title);
                    $('#livestockvariantEditDescription').val(data.description);

                    $('#livestockvariantEditModal').modal('show');
                },
                error: function(error) {
                    console.log('Error fetching Livestock data: ' + JSON.stringify(error));
                }
            });
        });
    });

</script>
