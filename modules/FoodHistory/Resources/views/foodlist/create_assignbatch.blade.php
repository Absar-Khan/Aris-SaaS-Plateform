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
                                <h3 class="mb-0">Assign Batch</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('food.index') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('food.addbatch') }}" method="POST">
                            @csrf
                            <div class="row">

                                <div class="form-group col-md-6">
                                    <label for="foodlist_id">Food Name <span class="text-danger">*</span></label>
                                    <select name="foodlist_id" class="form-control">
                                        <option value="" selected disabled>Select</option>
                                        <option value="{{ $food->id }}">{{ $food->name }}</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="date">Food Purchase and Distribute Unit <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="unit_name" id="reference" class="form-control"
                                        placeholder="Enter selling price" value="" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="shed_id">Sheds <span class="text-danger">*</span></label>
                                    <select name="shed_id" id="shed" class="form-control">
                                        <option value="" selected disabled>Select</option>
                                        @foreach ($shed as $item)
                                            <option value="{{ $item->id }}">{{ $item->sh_no . '.' . $item->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="shed_id">Batch Title <span class="text-danger">*</span></label>
                                    <select name="shedassign_id" id="batch" class="form-control">
                                        <option value="" selected disabled>Select</option>
                                    </select>
                                </div>


                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="date">Everyday Demand <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="demand" id="reference" class="form-control"
                                        placeholder="Enter Everyday Demand" value="" required>
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="reference">Description <span
                                            class="text-danger">*</span></label>
                                    <textarea name="description" id="reference" class="form-control" placeholder="Enter Description" required=""
                                        cols="5" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary text-white">Add</button>
                            </div>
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
                    url: '/food-history/fetch-batch-titles',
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
