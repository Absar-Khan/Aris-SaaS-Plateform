@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Reproduction') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Edit Birth From:</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{ route('reproduction.index') }}" class="btn btn-sm btn-info">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{ route('reproduction.update', $repo->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div id="form-group-date" class="form-group col-md-4">
                                    <label class="form-control-label" for="date">shed*</label>
                                    <select class="form-select w-100" name="shed_id" id="shed" aria-label="select"
                                        required>
                                        <option selected disabled>Select</option>
                                        @foreach ($shed as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $repo->shed_id ? 'selected' : '' }}>{{ $item->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-4">
                                    <label class="form-control-label" for="amount">Batch*</label>
                                    <select class="form-select w-100" name="batch_id" id="batch" aria-label="select"
                                        required>
                                        <option selected disabled>Select</option>
                                    </select>
                                </div>

                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">LiveStock*</label>
                                    <select class="form-select w-100" name="livestock_id" id="livestock" aria-label="select"
                                        required>
                                        <option value="" selected disabled>Select</option>
                                    </select>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Variant *</label>
                                    <select class="form-select w-100" name="variant_id" id="variant" aria-label="select"
                                        required>
                                        <option selected disabled>Select</option>
                                    </select>
                                </div>


                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Birth Quantity*</label>
                                    <input step=".01" type="number" min="0" name="birth_quantity" id="reference"
                                        class="form-control form-control" placeholder="Enter birth quantity" value=""
                                        required>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Birth Date*</label>
                                    <input step=".01" type="date" name="birth_date" id="reference"
                                        class="form-control form-control" placeholder="Enter Date" value="" required>
                                </div>
                            </div>
                            <h3>Assign To:</h3>
                            <div class="row">
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Sheds*</label>
                                    <select class="form-select w-100 shed-select" name="new_shed_id" id="newshed"
                                        aria-label="select" required>
                                        <option selected disabled>Select</option>
                                        @foreach ($shed as $item)
                                            <option value="{{ $item->id }}" data-shed-id="{{ $item->id }}">
                                                {{ $item->sh_no . '.' . $item->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="hidden" name="new_batch_no" id="batch_no_auto">
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">New Batch Title*</label>
                                    <select class="form-select w-100" name="new_batch_title" id="newbatchtitle"
                                        aria-label="select" required>
                                        <option selected disabled>Select</option>

                                    </select>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Approx Selling Price Per
                                        Quantity*</label>
                                    <input step=".01" type="number" name="selling_price" id="reference"
                                        class="form-control form-control" placeholder="Enter Selling Price"
                                        value="" required>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Assign Date*</label>
                                    <input step=".01" type="date" name="assign_date" id="reference"
                                        class="form-control form-control" placeholder="description" value=""
                                        required>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Description*</label>
                                    <input step=".01" type="text" name="description" id="reference"
                                        class="form-control form-control" placeholder="Description" value=""
                                        required>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary">Update Reproduction</button>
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
                    url: '/reproduction/final-batch-titles',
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
        ////////
        $(document).ready(function() {
            $('#batch').change(function() {
                var batchId = $(this).val();

                $.ajax({
                    url: '/reproduction/final-livestock-variant',
                    method: 'POST',
                    data: {
                        batch_id: batchId,
                        '_token': '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        var livestockOptions =
                            '<option value="" selected disabled>Select</option>';
                        livestockOptions += '<option value="' + response.livestock.id +
                            '" selected>' + response.livestock.name + '</option>';

                        var variantOptions =
                            '<option value="" selected disabled>Select</option>';
                        variantOptions += '<option value="' + response.variant.id +
                            '" selected>' + response.variant.title + '</option>';

                        $('#livestock').html(livestockOptions).prop('disabled', false);
                        $('#variant').html(variantOptions).prop('disabled', false);
                        $('#livestock-variant-container').show();
                    },
                    error: function(error) {
                        console.error('Error fetching Livestock and Variant:', error);
                    }
                });
            });
        });


        document.addEventListener("DOMContentLoaded", function() {
            const shedsSelect = document.getElementById('newshed');
            const batchNoAuto = document.getElementById('batch_no_auto');
            const newBatchTitleSelect = document.getElementById('newbatchtitle');

            $('#newshed').on('change', function() {
                const selectedOption = shedsSelect.options[shedsSelect.selectedIndex];
                const shedId = selectedOption.getAttribute("data-shed-id");

                console.log("Selected Shed ID:", shedId);

                if (shedId) {
                    fetch(`/reproduction/get-next-batch-number/${shedId}`)
                        .then(response => response.json())
                        .then(data => {
                            console.log("Response Data:", data);

                            newBatchTitleSelect.innerHTML = '<option selected disabled>Select</option>';

                            const option = document.createElement('option');
                            option.value = `${data.prefix}-${data.nextBatchNumber}`;
                            option.textContent = `${data.prefix}-${data.nextBatchNumber}`;
                            newBatchTitleSelect.appendChild(option);

                        })
                        .catch(error => {
                            console.error('Error fetching next batch number:', error);
                        });
                }
            });
        });
    </script>
@endpush
