@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock Variant') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Name</th>
                                    <th>Purchase Quantity (Pcs)</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($livestock_variants))
                                    @foreach ($livestock_variants as $index => $variant)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $variant->title }}</td>
                                            <td>{{ optional($variant->purchased)->sum('total') }}</td>
                                            <td>{{ $variant->description }}</td>

                                            <td>
                                                <button class="btn btn-warning btn-sm btn-edit"
                                                    data-id="{{ $variant->id }}">
                                                    <i class="fas fa-edit"></i> Edit</button>
                                                    <a class="btn btn-danger btn-sm text-white" data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal_{{ $variant->id }}">
                                                        <i class="fas fa-trash"></i> Delete</a>
                                            </td>

                                            <div class="modal fade" id="confirmDeleteModal_{{ $variant->id }}"
                                                tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('livestock-variant.destroy', $variant->id) }}"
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

        <!-- Variant Modal -->
        <div class="modal fade" id="variantModal" tabindex="-1" role="dialog" aria-labelledby="variantModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="variantModalLabel">Edit Livestock</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editLivestockForm" action="{{ route('livestock-variant.update') }}" method="post">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="id" id="livestockVariantId">
                            <div class="col-xs-12">
                                <table class="table table-striped table-hover table-bordered">
                                    <tbody>
                                        <tr>
                                            <td width="50%">Livestock Name: </td>
                                            <td width="50%">
                                                <input type="text" class="form-control"
                                                    id="livestockName" readonly>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-group">
                                <label for="livestockEditName">Title:</label>
                                <input type="text" id="livestockVariantTitle" class="form-control" name="title" placeholder="Enter Title">
                            </div>
                            <div class="form-group">
                                <label for="livestockEditDescription">Description:</label>
                                <textarea class="form-control" name="description" placeholder="Enter Description" id="livestockVariantDescription"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        @include('layouts.footers.auth')
    @endsection

    @push('js')
    <script>
        $(document).ready(function () {
            $('.btn-edit').click(function () {
                var variantId = $(this).data('id');

                $.ajax({
                    url: '/livestock-variant/edit/' + variantId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#livestockVariantId').val(data.id);
                        $('#livestockName').val(data.livestock.name);
                        $('#livestockVariantTitle').val(data.title);
                        $('#livestockVariantDescription').val(data.description);

                        // Assuming you want to open the modal for editing
                        $('#variantModal').modal('show');
                    },
                    error: function (error) {
                        console.log('Error fetching Variant data: ' + JSON.stringify(error));
                    }
                });
            });
        });
    </script>
@endpush
