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
                                <h3 class="mb-0">Assign Product</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('productionlist.alllist') }}" class="btn btn-sm btn-primary">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('productionlist.assign') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div id="form-group-amount" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Product Name</label>
                                    <select class="form-select input-width" name="product_id" aria-label="Livestock id"
                                        style="width: 310px;">
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    </select>
                                </div>
                                <div id="form-group-date" class="form-group col-md-4">
                                    <label class="form-control-label" for="date">Category</label>
                                    <input step=".01" type="text" name="category_name" id="reference"
                                        class="form-control form-control" placeholder="Enter Category Name"
                                        value="{{ $product->productioncategory->name }}" required="" readonly>
                                </div>
                                <div id="form-group-date" class="form-group col-md-4">
                                    <label class="form-control-label" for="shed">Sheds</label>
                                    <select class="form-select input-width" name="shed_id" id="shed" aria-label="Shed"
                                        style="width: 310px;">
                                        <option value="" selected disabled>Select</option>
                                        @foreach ($shed as $items)
                                            <option value="{{ $items->id }}">{{ $items->sh_no . '.' . $items->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Batch Title</label>
                                    <select class="form-select input-width" name="shedassign_id" id="batch"
                                        aria-label="Livestock id" style="width: 310px;">
                                        <option value="" selected disabled>Select</option>
                                    </select>
                                </div>

                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Description</label>
                                    <textarea name="description" id="reference" class="form-control" placeholder="Enter Description" required=""></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary text-white">Add Product</button>
                        </form>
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

@push('js')
    <script>
        $(document).ready(function() {
            $('#shed').on('change', function() {
                var shedId = $(this).val();
                $.ajax({
                    url: '/reproduction/fetch-batch-titles',
                    method: 'POST',
                    data: {
                        shed_id: shedId,
                        '_token': '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        var options = '<option value="" selected disabled>Select</option>';
                        $.each(response.batches, function(id, batchTitle) {
                            options += '<option value="' + id + '">' + batchTitle +
                                '</option>';
                        });
                        $('#batch').html(options);
                    },
                    error: function(error) {
                        console.error('Error fetching batch titles:', error);
                    }
                });
            });
        });
    </script>
@endpush
