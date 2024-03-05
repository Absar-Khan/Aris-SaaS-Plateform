@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Food') }}
@endsection

<style>
    .add-reproduction-button {
        margin-left: 850px;
    }

    .swal2-container {
        z-index: 100005 !important;
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container mt-4">
        <form action="{{ route('stock.adddistribute') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="input3" class="form-label">Distribute Date*</label>
                    <input type="date" class="form-control" name="distribute_date" placeholder="dd/MM/YY">
                </div>
            </div>
            @if ($dataBatches)
                @foreach ($dataBatches as $item)
                    <input type="hidden" name="assignbatch_id" value="{{ $item->assignbatch_id }}">
                    <input type="hidden" name="batch_id[]" value="{{ $item->id }}">
                    <input type="hidden" name="foodlist_id" value="{{ optional($item->foodlist)->id }}">
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label for="input1" class="form-label">Shed*</label>
                            <input type="text" class="form-control"
                                value="{{ optional($item->shedassign->shed)->title }}" readonly>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="input2" class="form-label">Batch*</label>
                            <input type="text" class="form-control"
                                value="{{ optional($item->shedassign)->batch_title }}" readonly>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="input3" class="form-label">Demand*</label>
                            <input type="text" class="form-control" value="{{ $item->instock_quantity }}" readonly>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="input3" class="form-label">Distribute*</label>
                            <input type="number" class="form-control" name="distribute[]"
                                data-available-quantity={{ $item->instock_quantity }} placeholder="Enter Distribute">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="input3" class="form-label">Note*</label>
                            <input type="text" class="form-control" name="note[]" placeholder="Enter Note">
                        </div>

                    </div>
                @endforeach
            @endif
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const distributeQuantityInputs = document.querySelectorAll("[name='distribute[]']");

            distributeQuantityInputs.forEach(distributeQuantityInput => {
                distributeQuantityInput.addEventListener("input", function() {
                    const enteredQuantity = parseInt(distributeQuantityInput.value) || 0;
                    const availableQuantity = parseInt(distributeQuantityInput.getAttribute(
                        "data-available-quantity")) || 0;

                    if (enteredQuantity > availableQuantity) {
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
                                document.querySelector('.my-swal .swal2-popup').style
                                    .zIndex = 9999;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                distributeQuantityInput.value = availableQuantity;
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
