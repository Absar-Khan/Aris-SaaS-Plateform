@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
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
                                <h3 class="mb-0">Birth From:</h3>
                            </div>

                            <div class="col-4 text-right">
                                <a href="{{route('reproduction.index')}}" class="btn btn-sm btn-primary">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div class="card-body">
                        <form action="{{route('reproduction.store')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div id="form-group-date" class="form-group col-md-4">
                                    <label class="form-control-label" for="date">shed*</label>
                                    <select class="form-select w-100" name="shed_id" id="shed" aria-label="select">
                                        <option selected disabled>Select</option>
                                            @foreach ($shed as $sheds)
                                                <option value="{{ $sheds->id }}">{{ $sheds->title }}</option>
                                            @endforeach
                                    </select>
                                </div>
                                <div id="form-group-amount" class="form-group col-md-4">
                                    <label class="form-control-label" for="amount">Batch*</label>
                                    <select class="form-select w-100" name="batch_id" id="batch" aria-label="select">
                                        <option selected disabled>Select</option>

                                    </select>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">LiveStock*</label>
                                    <select class="form-select w-100" name="livestock_id" id="livestock" aria-label="select">
                                        <option selected disabled>Select</option>

                                    </select>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Variant *</label>
                                    <select class="form-select w-100" name="variant_id" id="variant" aria-label="select">
                                        <option selected disabled>Select</option>

                                    </select>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Birth Quantity*</label>
                                    <input step=".01" type="number" min="0" name="birth_quantity" id="reference"
                                        class="form-control form-control   " placeholder="Enter birth quantity" value=""
                                        required="">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Birth Date*</label>
                                    <input step=".01" type="date" name="date" id="reference"
                                        class="form-control form-control   " placeholder="Enter Date" value=""
                                        required="">
                                </div>
                            </div>
                                <div class="row">
                                    <h3>Assign To:</h3>
                                </div>
                                <div class="row">
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Sheds*</label>
                                    <select class="form-select w-100 shed-select" name="shed_id" id="shed" aria-label="select">
                                        <option selected disabled>Select</option>
                                            @foreach ($shed as $sheds)
                                            <option
                                            value="{{ $sheds->id }}"
                                            data-shed-id="{{ $sheds->id }}">
                                            {{ $sheds->sh_no . '.' . $sheds->title }}
                                        </option>
                                            @endforeach
                                    </select>
                                </div>

                                <input type="hidden"
                                    name="batch_no" id="batch_no_auto">
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">New Batch Title*</label>
                                    <select class="form-select w-100" name="batch_id" id="new-batch-title" aria-label="select">
                                        <option selected disabled>Select</option>

                                    </select>
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Approx Selling Price Per
                                        Quantity*</label>
                                    <input step=".01" type="text" name="description" id="reference"
                                        class="form-control form-control   " placeholder="description" value=""
                                        required="" fdprocessedid="ikjs6">
                                </div>
                                <div id="form-group-reference" class="form-group col-md-4">
                                    <label class="form-control-label" for="reference">Assign Date*</label>
                                    <input step=".01" type="text" name="description" id="reference"
                                        class="form-control form-control   " placeholder="description" value=""
                                        required="" fdprocessedid="ikjs6">
                                </div>

                            </div>
                                <button type="submit" class="btn btn-primary">Add</button>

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
                    options += '<option value="' + id + '">' + batchTitle + '</option>';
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
    $('#batch').on('change', function() {
        var batchId = $(this).val();
        if (!batchId) {
            $('#livestock-variant-container').hide();
            return;
        }

        $.ajax({
            url: '/reproduction/fetch-livestock-variant',
            method: 'POST',
            data: {
                batch_id: batchId,
                '_token': '{{ csrf_token() }}',
            },
            success: function(response) {
                var livestockOptions = '<option value="" selected disabled>Select</option>';
                $.each(response.livestock, function(id, name) {
                    livestockOptions += '<option value="' + id + '">' + name + '</option>';
                });

                var variantOptions = '<option value="" selected disabled>Select</option>';
                $.each(response.variants, function(id, title) {
                    variantOptions += '<option value="' + id + '">' + title + '</option>';
                });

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
            const shedsSelects = document.querySelectorAll('.shed-select');
            shedsSelects.forEach(shedsSelect => {
                shedsSelect.addEventListener("change", function() {
                const variantId = shedsSelect.getAttribute('data-livestock');
                const newBatchTitleInput = document.getElementById(`new_batch_title_${variantId}`);
                const batchNoAuto = document.getElementById(`batch_no_auto_${variantId}`);
                const selectedOption = shedsSelect.options[shedsSelect.selectedIndex];
                const shedId = selectedOption.getAttribute("data-shed-id");

                console.log("Selected Shed ID:", shedId);

                fetch(`/shed/assign/get-next-batch-number/${shedId}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log("Response Data:", data);
                        newBatchTitleInput.value = `${data.prefix}-${data.nextBatchNumber}`;
                        batchNoAuto.textContent = `${data.nextBatchNumber}`;
                        batchNoInput.value = `${data.nextBatchNumber}`;
                    })
                    .catch(error => {
                        console.error('Error fetching next batch number:', error);
                    });
            });
            })
        });
 </script>
@endpush
