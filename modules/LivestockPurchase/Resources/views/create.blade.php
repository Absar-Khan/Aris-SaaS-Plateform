@extends('layouts.app', ['title' => __('Livestock Purchase')])

@section('admin_title')
    {{ __('Livestock Purchase') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>

    <div class="container mt-4">
        <!-- Form row -->
        <form id="livestockPurchaseForm">

        <div class="row d-flex justify-content-end">
            <div class="col-md-4">
                <div class="form-select">
                    <label for="livestock_id">Livestock Name: <span class="text-danger">*</span></label>
                    <select class="form-select input-width" id="livestock_id" name="livestock_id" aria-label="Livestock id">
                        <option selected>Select</option>
                        @if(isset($livestocks))
                        @foreach ($livestocks as $livestock)
                        <option value="{{ $livestock->id }}">{{ $livestock->name }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-select">
                    <label for="livestock_variant_id">Livestock Variant: <span class="text-danger">*</span></label>
                    <select class="form-select input-width" id="livestock_variant_id" name="livestock_variant_id" aria-label="Livestock id">
                        <option selected>Select</option>
                        <option value="1">One</option>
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
                    <input type="number" class="form-control input-width" id="total" name="total" id="discount" placeholder="Enter Total">
                </div>
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-primary" id="addLivestockPurchase" style="margin-left: 260px;">
                    <i class="fas fa-plus-circle"></i> Add
                </button>
            </div>
        </div>
    </form>

        <!-- Table and form row -->
        <div class="row mt-5">
            <div class="col-md-8">
                <table id="livestockTable" class="table">
                    <thead>
                        <tr>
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
            <div class="col-md-4 mt-5">
                <form>
                    <div class="form-group">
                        <label for="input3">Supplier <span class="text-danger">*</span></label>
                        <select class="form-select" aria-label="Default select example">
                            <option selected>Open this select menu</option>
                            <option value="1">One</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="input3">Purchase Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="input3">
                    </div>
                    <div class="row col-12">
                        <div class="form-group col-6">
                            <label for="input3">Sub Total <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="input3">
                        </div>
                        <div class="form-group col-6">
                            <label for="input3">Bill No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="input3">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="button bg-primary-light" style="width: 100%;">
                            <input type="checkbox" id="paymentCheckBox">
                            <label for="paymentCheckBox">Click here to payment now.</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="input3">Note <span class="text-danger">*</span></label>
                        <textarea name="note" id="" cols="36" rows="7"></textarea>
                    </div>
                    <button type="button" class="btn btn-info">Submit</button>
                </form>
            </div>
        </div>
    </div>
    @include('layouts.footers.auth')
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById('addLivestockPurchase').addEventListener('click', function () {
            saveLivestockPurchase();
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
            beforeSend: function(){
                $('#create_new').html('....Please wait');
            },
            success: function(response){
                console.log(response);

                // Assuming your response is a JSON object with the new LivestockPurchase data
                var newRow = '<tr>' +
                    '<td>' + response.data.livestock_id + '</td>' +
                    '<td>' + response.data.livestock_variant_id + '</td>' +
                    '<td>' + response.data.unit_price + '</td>' +
                    '<td>' + response.data.quantity + '</td>' +
                    '<td>' + response.data.discount + '</td>' +
                    '<td>' + response.data.total + '</td>' +
                    '<td>' +
                    '<button type="button" class="btn btn-danger"><i class="fas fa-trash"></i></button>' +
                    '</td>' +
                    '</tr>';

                // Append the new row to the table body
                $('#livestockTable tbody').append(newRow);

                // Clear the form fields if needed
                $('#livestockPurchaseForm')[0].reset();
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }
</script>



