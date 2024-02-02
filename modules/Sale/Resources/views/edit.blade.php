@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Edit Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div id="successMessage" class="alert alert-success" style="display: none;">
        <!-- Success message will be displayed here -->
    </div>

    <div class="container mt-4">
        <!-- Form row -->
        <form id="updatelivestockSaleForm">

            <div class="row d-flex justify-content-end">
                <div class="col-md-4">
                    <div>
                        <label for="shed_id">Shed: <span class="text-danger">*</span></label>
                        <select class="form-select w-100" name="shed_id" id="shed" aria-label="select">
                            <option selected disabled>Select</option>
                            @foreach ($sheds as $item)
                                <option value="{{ $item->id }}">{{ $item->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label class="form-control-label" for="amount">Batch: <span class="text-danger">*</span></label>
                        <select class="form-select w-100" name="batch_id" id="batch" aria-label="select">
                            <option selected disabled>Select</option>

                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div>
                        <label class="form-control-label" for="reference">LiveStock: <span
                                class="text-danger">*</span></label>
                        <select class="form-select w-100" name="livestock_id" id="livestock" aria-label="select">
                            <option selected disabled>Select</option>

                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label class="form-control-label" for="reference">Variant : <span
                                class="text-danger">*</span></label>
                        <select class="form-select w-100" name="variant_id" id="variant" aria-label="select">
                            <option selected disabled>Select</option>

                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="unit_price">Unit Price: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="unit_price" name="unit_price"
                            placeholder="Enter Unit Price">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="quantity">Quantity: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="sale_quantity" name="sale_quantity"
                            placeholder="Enter Quantity" data-available-quantity="">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="discount">Discount: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="discount" name="discount"
                            placeholder="Enter Discount">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="total">Total: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="total" name="total"
                            placeholder="Enter Total" readonly>
                        <input type="hidden" id="livestockTotalHidden" name="livestockTotalHidden">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-primary" id="addSaleVariant" style="margin-top: 34px;">
                        <i class="fas fa-plus-circle"></i> Update
                    </button>
                </div>
                <div class="col-md-2">
                    <b>
                        <div id="instockQuantityDisplay" style="margin-top: 40px;"></div>
                    </b>
                </div>
            </div>
        </form>

        <!-- Table and form row -->
        <div class="container border border-2">
            <div class="row mt-5">
                <div class="col-md-9">
                    <table id="livestockTable" class="table">
                        <thead class="table-success">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Livestock Name</th>
                                <th scope="col">Variant Name</th>
                                <th scope="col">Unit Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Discount</th>
                                <th scope="col">Total</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>

                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-3 mt-5">
                    <form id="updatefinalPurchaseForm">
                        <div class="form-group">
                            <label for="input3">Client <span class="text-danger">*</span></label>
                            <select class="form-select w-100" name="client_id" aria-label="select">
                                <option selected>Select</option>
                                @if (isset($clients))
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}"
                                            {{ $client->id == $editSale->client_id ? 'selected' : '' }}>
                                            {{ $client->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="purchase_date">Sale Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="purchased_date"
                                value="{{ $editSale->sale_date }}">
                        </div>
                        <div class="row col-12">
                            <div class="form-group col-6">
                                <label for="subTotal">Sub Total</label>
                                <input type="number" class="form-control" name="subtotal"
                                    value="{{ $editSale->total }}" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="button bg-primary-light" style="width: 100%;">
                                <input type="checkbox" id="paymentCheckBox" name="paymentCheckBox">
                                <label for="paymentCheckBox">Click here to payment now.</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="note">Note <span class="text-danger">*</span></label>
                            <textarea name="note" id="" cols="23" rows="7">{{ $editSale->note }}</textarea>
                        </div>
                        <button type="button" class="btn btn-info">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        @if ($editSale)
            <input type="hidden" value="{{ $editSale->id }}" name="editSaleId" id="editSaleId">
        @endif

        @include('layouts.footers.auth')
    @endsection

    @push('js')
        <script>
            let editSaleId = Number("{{ $editSale->id }}");
            document.addEventListener("DOMContentLoaded", function() {
                console.log("DOMContentLoaded event fired");
                document.getElementById('updatelivestockSaleForm').addEventListener('click', function() {
                    updatelivestockSaleForm(editSaleId);
                });

                $(document).on('click', '#livestockTable .btn-danger', function() {
                    var row = $(this).closest('tr');
                    var id = row.find('td:first').text();
                    deleteLivestockRecord(row, id);
                });
                // Fetch Livestock Sale details for editing
                editSaleId = $('#editSaleId').val();
                console.log("editSaleId:", editSaleId);
                if (editSaleId) {
                    fetchLivestockSaleDetails(editSaleId);
                }

                const saleQuantityInputs = document.querySelectorAll("[name='sale_quantity']");
                console.log('Number of sale quantity inputs:', saleQuantityInputs.length);

                saleQuantityInputs.forEach(saleQuantityInput => {
                    saleQuantityInput.addEventListener("input", function() {
                        console.log('Input event triggered!');
                        validateSaleQuantity(saleQuantityInput);
                    });
                });

                shedSelect.addEventListener("change", function() {
                    updateInstockQuantity();
                });

                function validateSaleQuantity(saleQuantityInput) {
                    const enteredQuantity = parseInt(saleQuantityInput.value) || 0;
                    console.log('Entered quantity:', enteredQuantity);

                    if (enteredQuantity > instockQuantity) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Warning...',
                            text: 'Please enter a valid value.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK',
                            customClass: {
                                container: 'my-swal',
                            },
                            onOpen: () => {
                                document.querySelector('.my-swal .swal2-popup').style.zIndex = 9999;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                saleQuantityInput.value = instockQuantity;
                            }
                        });
                    }
                }
            });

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
                        $('#batch').change();
                    },
                    error: function(error) {
                        console.error('Error fetching batch titles:', error);
                    }
                });
            });

            ////////
            $('#batch').change(function() {
                updateLivestockVariant();
            });

            $('#livestock').change(function() {
                updateInstockQuantity();
            });

            $('#variant').change(function() {
                updateInstockQuantity();
            });

            function updateLivestockVariant() {
                const batchId = $('#batch').val();

                $.ajax({
                    url: '/reproduction/fetch-livestock-variant',
                    method: 'POST',
                    data: {
                        batch_id: batchId,
                        '_token': '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        var livestockOptions = '<option value="' + response.livestock.id + '">' + response.livestock
                            .name + '</option>';
                        var variantOptions = '<option value="' + response.variant.id + '">' + response.variant
                            .title + '</option>';

                        $('#livestock').html(livestockOptions).prop('disabled', false);
                        $('#variant').html(variantOptions).prop('disabled', false);
                        $('#livestock-variant-container').show();

                        // Update the global instock_quantity
                        instockQuantity = response.instock_quantity;

                        $('#livestock').change();
                        $('#variant').change();
                    },
                    error: function(error) {
                        console.error('Error fetching Livestock and Variant:', error);
                    }
                });
            }

            function updateInstockQuantity() {
                const shedId = $('#shed').val();
                const batchId = $('#batch').val();
                const livestockId = $('#livestock').val();
                const variantId = $('#variant').val();

                console.log('Debug: shedId', shedId);
                console.log('Debug: batchId', batchId);
                console.log('Debug: livestockId', livestockId);
                console.log('Debug: variantId', variantId);

                if (shedId && batchId && livestockId && variantId) {
                    $.ajax({
                        url: '{{ route('sale.instock.quantity') }}',
                        type: 'GET',
                        data: {
                            shed_id: shedId,
                            batch_id: batchId,
                            livestock_id: livestockId,
                            variant_id: variantId,
                        },
                        success: function(response) {
                            instockQuantity = response.instock_quantity;
                            $('#livestockTotalHidden').val(response.instock_quantity);
                            $('#instockQuantityDisplay').html('Instock Quantity: ' + response.instock_quantity);
                        },
                        error: function(error) {
                            console.error('Error fetching instock_quantity:', error);
                        }
                    });
                } else {
                    console.error('One or more required values are missing.');
                }
            }

            $(document).ready(function() {
                updateLivestockVariant();
            });

            function fetchLivestockSaleDetails(id) {
                $.ajax({
                    url: '/sale/getDetails/' + id,
                    type: 'GET',
                    success: function(response) {
                        var newRow = '<tr>' +
                            '<td>' + response.data.id + '</td>' +
                            '<td>' + response.data.livestock_name + '</td>' +
                            '<td>' + response.data.livestock_variant_title + '</td>' +
                            '<td>' + response.data.unit_price + '</td>' +
                            '<td>' + response.data.quantity + '</td>' +
                            '<td>' + response.data.discount + '</td>' +
                            '<td>' + response.data.total + '</td>' +
                            '<td>' +
                            '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                            '</td>' +
                            '</tr>';

                        $('#livestockTable tbody').append(newRow);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function updatelivestockSaleForm(editSaleId) {
                var formData = new FormData(document.getElementById('updatelivestockSaleForm'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: '/sale/update/' + editSaleId,
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#create_new').html('....Please wait');
                    },
                    success: function(response) {
                        console.log(response);

                        // Find and update the existing row
                        var existingRow = $('#livestockTable tbody').find('td:first:contains(' + response.data.id +
                            ')').closest('tr');

                        if (existingRow.length) {
                            existingRow.html(
                                '<td>' + response.data.id + '</td>' +
                                '<td>' + response.data.shed_assign.livestock.name + '</td>' +
                                '<td>' + response.data.shed_assign.variant.title + '</td>' +
                                '<td>' + response.data.unit_price + '</td>' +
                                '<td>' + response.data.quantity + '</td>' +
                                '<td>' + response.data.discount + '</td>' +
                                '<td>' + response.data.total + '</td>' +
                                '<td>' +
                                '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                                '</td>'
                            );

                            $('#updatelivestockSaleForm')[0].reset();

                            if (response.success) {
                                $('#successMessage').html(response.message).fadeIn();
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }


            function deleteLivestockRecord(row, id) {
                $.ajax({
                    url: '/livestock-purchase/delete/' + id,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        row.remove();

                        if (response.success) {
                            $('#successMessage').html(response.message).fadeIn();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            $(document).ready(function() {
                $('#livestock_id').change(function() {
                    var livestockId = $(this).val();
                    $.ajax({
                        url: '/livestock-purchase/getLivestockVariants/' + livestockId,
                        type: 'GET',
                        success: function(data) {
                            $('#livestock_variant_id').empty();
                            $.each(data, function(key, value) {
                                $('#livestock_variant_id').append('<option value="' + value
                                    .id + '">' + value.title + '</option>');
                            });
                        }
                    });
                });

                $('#unit_price, #sale_quantity, #discount').on('input', function() {
                    var unitPrice = parseFloat($('#unit_price').val()) || 0;
                    var quantity = parseFloat($('#sale_quantity').val()) || 0;
                    var discount = parseFloat($('#discount').val()) || 0;
                    var total = (unitPrice * quantity) - discount;

                    $('#total').val(total.toFixed(2));
                    $('#livestockTotalHidden').val(total.toFixed(2)).trigger('change');
                });

                $('#livestockTotalHidden').change(function() {
                    var livestockTotal = parseFloat($(this).val()) || 0;
                    $('#subTotal').val(livestockTotal.toFixed(2));
                });

                var todayDate = new Date().toISOString().split('T')[0];
                $('#purchase_date').val(todayDate);
            });

            $(document).ready(function() {
                $.ajax({
                    url: '/livestock-purchase/getPreviousBillNumber',
                    type: 'GET',
                    success: function(data) {
                        $('#bill_no').val(data.previousBillNumber);
                        generateNextBillNumber(data.previousBillNumber, function(nextBillNumber) {
                            $('#bill_no').val(nextBillNumber);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });

                function generateNextBillNumber(previousBillNumber, callback) {
                    var numericPart = parseInt(previousBillNumber.match(/\d+/)[0]);
                    var nextBillNumber = numericPart + 1;
                    callback(nextBillNumber);
                }

                $('#updatefinalPurchaseForm button[type="button"]').click(function() {
                    var formData = new FormData(document.getElementById('updatefinalPurchaseForm'));
                    formData.append('_method', 'PUT');

                    $.ajax({
                        url: "/sale/final/update/" + editSaleId,
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $('#create_new').html('....Please wait');
                        },
                        success: function(response) {
                            console.log(response);
                            $('#updatefinalPurchaseForm')[0].reset();

                            if (response.success) {
                                $('#successMessage').html(response.message).fadeIn();
                                setTimeout(function() {
                                    location.reload();
                                }, 2000);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                });
            });
        </script>
    @endpush
