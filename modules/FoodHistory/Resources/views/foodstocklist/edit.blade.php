@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Edit Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div class="container mt-4">
        <!-- Form row -->
        <form id="updateFoodPurchaseForm">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="livestock_id">Food Name<span class="text-danger">*</span></label>
                        <select class="form-select input-width" id="livestock_id" name="foodlist_id" aria-label="Livestock id" style="width: 343px;">
                            <option selected disabled>Select</option>
                            @foreach ($foodlist as $item)
                                <option value="{{ $item->id }}"{{ $item->id == $food->foodlist_id ? 'selected' : '' }}>
                                    {{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="unit_price">Unit Price: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="unit_price" name="unit_price" placeholder="Enter Unit Price">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="quantity">Quantity: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="quantity" name="quantity" placeholder="Enter Quantity">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="discount">Discount: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="discount" name="discount" placeholder="Enter Discount">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="total">Total: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control input-width" id="total" name="total" placeholder="Enter Total" readonly>
                        <input type="hidden" id="livestockTotalHidden" name="livestockTotalHidden">
                    </div>
                </div>
                <div class="col-md-12">
                    <button type="button" class="btn btn-primary" id="updateFoodPurchase">
                        <i class="fas fa-plus-circle"></i> Update
                    </button>
                </div>
            </div>
        </form>
    </div>



    <!-- Table and form row -->
    <div class="container border border-2">
        <div class="row mt-5">
            <div class="col-md-9">
                <table id="livestockTable" class="table">
                    <thead class="table-success">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Product Name</th>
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
                <form id="updatefinalFoodForm">
                    <div class="form-group">
                        <label for="input3">Supplier<span class="text-danger">*</span></label>
                        <select class="form-select w-100" name="supplier_id" aria-label="select">
                            <option selected disabled>Select</option>
                            @foreach ($supplier as $item)
                                <option value="{{ $item->id }}"{{ $item->id == $food->supplier_id ? 'selected' : '' }}>
                                    {{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="purchase_date">Purchase Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="purchase_date" value="{{ $food->purchase_date }}">
                    </div>
                    <div class="row col-12">
                        <div class="form-group col-6">
                            <label for="subTotal">Sub Total</label>
                            <input type="number" class="form-control" name="subtotal" value="{{ $food->total }}" readonly>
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
                        <textarea name="note" id="" cols="23" rows="7">{{ $food->note }}</textarea>
                    </div>
                    <button type="button" class="btn btn-info">Submit</button>
                </form>
            </div>
        </div>
    </div>
    @if ($food)
        <input type="hidden" value="{{ $food->id }}" name="foodId" id="foodId">
    @endif

    @include('layouts.footers.auth')
@endsection

@push('js')
        <script>
            let foodId = Number("{{ $food->id }}");
            document.addEventListener("DOMContentLoaded", function() {
                console.log("DOMContentLoaded event fired");
                document.getElementById('updateFoodPurchase').addEventListener('click', function() {
                    updateFoodPurchase(foodId);
                });

                $(document).on('click', '#livestockTable .btn-danger', function() {
                    var row = $(this).closest('tr');
                    var id = row.find('td:first').text();
                    deleteLivestockRecord(row, id);
                });
                // Fetch Livestock Purchase details for editing
                foodId = $('#foodId').val();
                console.log("foodId:",foodId);
                if (foodId) {
                    fetchLivestockPurchaseDetails(foodId);
                }
            });

            function fetchLivestockPurchaseDetails(id) {
                $.ajax({
                    url: '/food-stock/getDetails/' + id,
                    type: 'GET',
                    success: function(response) {
                        var newRow = '<tr>' +
                            '<td>' + response.data.id + '</td>' +
                            '<td>' + response.data.name + '</td>' +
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

            function updateFoodPurchase(foodId) {
                var formData = new FormData(document.getElementById('updateFoodPurchaseForm'));
                formData.append('_method', 'PUT');

                $.ajax({
                    url: '/food-stock/update/' + foodId,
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
                                '<td>' + response.data.foodlist.name + '</td>' +
                                '<td>' + response.data.unit_price + '</td>' +
                                '<td>' + response.data.quantity + '</td>' +
                                '<td>' + response.data.discount + '</td>' +
                                '<td>' + response.data.total + '</td>' +
                                '<td>' +
                                '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                                '</td>'
                            );

                            $('#updateFoodPurchaseForm')[0].reset();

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
                // $('#livestock_id').change(function() {
                //     var livestockId = $(this).val();
                //     $.ajax({
                //         url: '/livestock-purchase/getLivestockVariants/' + livestockId,
                //         type: 'GET',
                //         success: function(data) {
                //             $('#livestock_variant_id').empty();
                //             $.each(data, function(key, value) {
                //                 $('#livestock_variant_id').append('<option value="' + value
                //                     .id + '">' + value.title + '</option>');
                //             });
                //         }
                //     });
                // });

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
                $('#updatefinalFoodForm button[type="button"]').click(function() {
                    var formData = new FormData(document.getElementById('updatefinalFoodForm'));
                    formData.append('_method', 'PUT');

                    $.ajax({
                        url: "/food-stock/final/update/" + foodId,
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
