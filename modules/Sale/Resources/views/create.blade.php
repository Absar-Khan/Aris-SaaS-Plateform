@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Livestock Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div id="successMessage" class="alert alert-success" style="display: none;">
        <!-- Success message will be displayed here -->
    </div>

    <div class="container mt-4">
        <!-- Form row -->
        <form id="livestockPurchaseForm">

            <div class="row d-flex justify-content-end">
                <div class="col-md-4">
                    <div>
                        <label for="shed_id">Shed: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="shed_id" name="livestock_id"
                            aria-label="Livestock id" style="width: 343px;">
                            <option selected>Select</option>
                            @if (isset($livestocks))
                                @foreach ($livestocks as $livestock)
                                    <option value="{{ $livestock->id }}">{{ $livestock->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="batch_id">Batch: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="batch_id" name="livestock_variant_id"
                            aria-label="Livestock id" style="width: 343px;">
                            <option selected>Select</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div>
                        <label for="livestock_id">Livestock Name: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="livestock_id" name="livestock_id"
                            aria-label="Livestock id" style="width: 343px;">
                            <option selected>Select</option>
                            @if (isset($livestocks))
                                @foreach ($livestocks as $livestock)
                                    <option value="{{ $livestock->id }}">{{ $livestock->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <label for="livestock_variant_id">Livestock Variant: <span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="livestock_variant_id" name="livestock_variant_id"
                            aria-label="Livestock id" style="width: 343px;">
                            <option selected>Select</option>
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
                        <input type="number" class="form-control input-width" id="quantity" name="quantity"
                            placeholder="Enter Quantity">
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
                <div class="col-md-4">
                    <button type="button" class="btn btn-primary" id="addLivestockPurchase" style="margin-top: 34px;">
                        <i class="fas fa-plus-circle"></i> Add
                    </button>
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
                    <form id="finalPurchaseForm">
                        <div class="form-group">
                            <label for="input3">Client <span class="text-danger">*</span></label>
                            <select class="form-select w-100" name="client_id" aria-label="select">
                                <option selected>Select</option>
                                @if (isset($clients))
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="purchase_date">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="purchased_date" id="purchase_date">
                        </div>
                            <div class="form-group">
                                <label for="subTotal">Sub Total</label>
                                <input type="number" class="form-control" name="subtotal" id="subTotal" readonly>
                            </div>
                        <div class="form-group">
                            <div class="button bg-primary-light" style="width: 100%;">
                                <input type="checkbox" id="paymentCheckBox" name="paymentCheckBox">
                                <label for="paymentCheckBox">Click here to payment now.</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="note">Note <span class="text-danger">*</span></label>
                            <textarea name="note" id="" cols="23" rows="7"></textarea>
                        </div>
                        <button type="button" class="btn btn-info">Submit</button>
                    </form>
                </div>
            </div>
        </div>

        @include('layouts.footers.auth')
    @endsection

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById('addLivestockPurchase').addEventListener('click', function() {
                saveLivestockPurchase();
            });

            $(document).on('click', '#livestockTable .btn-danger', function() {
                var row = $(this).closest('tr');
                var id = row.find('td:first').text();
                deleteLivestockRecord(row, id);
            });

        });

        function saveLivestockPurchase() {
            var formData = new FormData(document.getElementById('livestockPurchaseForm'));

            $.ajax({
                url: '{{ route('livestock-purchase.store') }}',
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

                    var newRow = '<tr>' +
                        '<td>' + response.data.id + '</td>' +
                        '<td>' + response.data.livestock.name + '</td>' +
                        '<td>' + response.data.variant.title + '</td>' +
                        '<td>' + response.data.unit_price + '</td>' +
                        '<td>' + response.data.quantity + '</td>' +
                        '<td>' + response.data.discount + '</td>' +
                        '<td>' + response.data.total + '</td>' +
                        '<td>' +
                        '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                        '</td>' +
                        '</tr>';

                    $('#livestockTable tbody').append(newRow);

                    $('#livestockPurchaseForm')[0].reset();

                    if (response.success) {
                        $('#successMessage').html(response.message).fadeIn();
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

            $('#unit_price, #quantity, #discount').on('input', function() {
                var unitPrice = parseFloat($('#unit_price').val()) || 0;
                var quantity = parseFloat($('#quantity').val()) || 0;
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
                    console.log(data);
                    $('#bill_no').val(data.nextBillNumber);

                    // $('#bill_no').val(data.previousBillNumber);
                    // generateNextBillNumber(data.previousBillNumber, function(nextBillNumber) {
                    //     $('#bill_no').val(nextBillNumber);
                    // });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });

            // function generateNextBillNumber(previousBillNumber, callback) {
            //     var numericPart = parseInt(previousBillNumber.match(/\d+$/)[0]);
            //     var nextBillNumber = 'BILL' + (numericPart + 1);
            //     callback(nextBillNumber);
            // }

            $('#finalPurchaseForm button[type="button"]').click(function() {
                var formData = new FormData(document.getElementById('finalPurchaseForm'));

                $.ajax({
                    url: '{{ route('final-purchase.store') }}',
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

                        $('#finalPurchaseForm')[0].reset();

                        if (response.success) {
                            $('#successMessage').html(response.message).fadeIn();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });

            });
        });
    </script>
