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
                                <h3 class="mb-0">Edit Food Purchase List</h3>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <form class="form-inline" method="post" action="{{ route('purchase.store') }}">
                                    @csrf
                                    <div class="form-group mr-2">
                                        <div class="form-group" style="position: relative; z-index: 1051;">
                                            <label for="foodUnit">Food Name:</label><br>

                                            <select class="form-control" name="foodlist_id" id="foodUnit"
                                                style="width:225px;">
                                                <option value="" selected disabled>Select</option>
                                                @foreach ($foodlists as $foodlist)
                                                    <option value="{{ $foodlist->id }}">{{ $foodlist->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group mr-2">
                                        <label for="field2"></label>
                                        <input type="number" class="form-control" id="field2" name="unit_price"
                                            placeholder="Unit Price" onchange="calculatetotal()">
                                    </div>
                                    <div class="form-group mr-2">
                                        <label for="field3"></label>
                                        <input type="number" class="form-control" id="field3" name="quantity"
                                            placeholder="Quantity" onchange="calculatetotal()">
                                    </div>
                                    <div class="form-group mr-2">
                                        <label for="field4"></label>
                                        <input type="number" class="form-control" id="field4" name="discount"
                                            placeholder="Discount" onchange="calculatetotal()">
                                    </div>
                                    <div class="form-group mr-2">
                                        <label for="field5"></label>
                                        <input type="number" class="form-control" id="field5" name="total"
                                            placeholder="Total" readonly>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>

                        @if (session()->has('success'))
                            <div class="alert alert-success mt-4">{{ session('success') }}</div>
                        @endif
                        <div class="row mt-3">
                            <!-- Table Section -->
                            <div class="col-8">
                                <div class="table-responsive">
                                    <table class="table align-items-center table-flush">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Food Name</th>
                                                <th>Unit Price</th>
                                                <th>Quantity</th>
                                                <th>Discount</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($food as $foods)
                                                <tr>
                                                    <td>{{ $foods->foodlist->name }}</td>
                                                    <td>{{ $foods->unit_price }}</td>
                                                    <td>{{ $foods->quantity }}</td>
                                                    <td>{{ $foods->discount }}</td>
                                                    <td>{{ $foods->total }}</td>
                                                    <td>
                                                        <button class="btn btn-danger" data-toggle="modal"
                                                            data-target="#DeleteFoodModal_{{ $foods->id }}">Delete</button>
                                                    </td>
                                                </tr>
                                                <div class="modal fade" id="DeleteFoodModal_{{ $foods->id }}"
                                                    tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('purchase.delete', $foods->id) }}"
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
                                                                        data-dismiss="modal">Cancel</button>
                                                                    <button type="submit"
                                                                        class="btn btn-danger">Delete</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @empty
                                                <!-- Handle empty data -->
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-1"></div>
                            <!-- Food Dropdown Section -->
                            <div class="col-3">
                                <form action="{{ route('purchase.supplier.update', $foodsupplier->id) }}" method="post">
                                    @csrf
                                    @method('put')
                                    <div class="form-group" style="position: relative; z-index: 1051;">
                                        <label for="foodUnit">Supplier:</label><br>

                                        <select class="form-control" name="supplier_id" id="foodUnit">
                                            <option value="" selected disabled>Select</option>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}"
                                                    {{ $supplier->id == $foodsupplier->supplier_id ? 'selected' : '' }}>
                                                    {{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="date">Date:</label>
                                        <input type="date" class="form-control" value="{{ $foodsupplier->date }}"
                                            id="date" name="date">
                                    </div>
                                    <div class="form-group">
                                        <label for="subtotal">Subtotal:</label>
                                        <input type="number" class="form-control"
                                            value="{{ $foodsupplier->sub_total }}" id="subtotal" name="sub_total">
                                    </div>

                                    <div class="form-group">
                                        <label>
                                            <input type="checkbox" id="showAdditionalForm"> Click here to payment Now
                                        </label>
                                    </div>

                                    <!-- Additional Form -->
                                    <div id="additionalForm" style="display: none;">
                                        <hr>
                                        {{-- <label>Additional Form:</label> --}}
                                        <div class="form-group">
                                            <label for="additionalDate">Paid Amount:</label>
                                            <input type="number" class="form-control"
                                                value="{{ $foodsupplier->paid_by }}" id="additionalDate"
                                                name="paid_amount">
                                        </div>
                                        <div class="form-group">
                                            <label for="foodUnit">Paid By:</label>
                                            <select class="form-control" name="paid_by" id="foodUnit"
                                                style="width:210px;">
                                                <option value="cash">Cash</option>
                                                <option value="cheque">Cheque</option>
                                                <option value="other">Other</option>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="additionalSubtotal">Ref No:</label>
                                            <input type="number" class="form-control"
                                                value="{{ $foodsupplier->ref_no }}" id="additionalSubtotal"
                                                name="ref_no">
                                        </div>
                                        <div class="form-group">
                                            <label for="description">Description:</label>
                                            <textarea class="form-control" id="description" name="description" rows="2">{{ $foodsupplier->description }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="additionalDescription">Note:</label>
                                            <textarea class="form-control" id="additionalDescription" name="note" rows="1">{{ $foodsupplier->note }}</textarea>
                                        </div>

                                    </div>
                                    <!-- Submit Button -->
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>


                        <script>
                            function calculatetotal() {
                                var price = parseFloat(document.getElementById('field2').value || 0);
                                var quantity = parseFloat(document.getElementById('field3').value || 0);
                                var discount = parseFloat(document.getElementById('field4').value || 0);
                                var total = (price * quantity) - discount;
                                document.getElementById('field5').value = total.toFixed(2);
                            }

                            function calculateEditTotal() {
                                var price = parseFloat(document.getElementById('field2').value || 0);
                                var quantity = parseFloat(document.getElementById('field3').value || 0);
                                var discount = parseFloat(document.getElementById('field4').value || 0);
                                var total = (price * quantity) - discount;
                                document.getElementById('field6').value = total.toFixed(2);
                            }
                            document.getElementById('showAdditionalForm').addEventListener('change', function() {
                                var additionalForm = document.getElementById('additionalForm');
                                additionalForm.style.display = this.checked ? 'block' : 'none';
                            });
                        </script>
                    @endsection
