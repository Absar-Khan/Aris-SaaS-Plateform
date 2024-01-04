@extends('layouts.app', ['title' => __('Livestock')])

@section('admin_title')
    {{ __('Livestock') }}
@endsection

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8 mt--4">
    </div>
    <div class="container-fluid mt--8">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0 text-center">
                        <div class="row align-items-center">
                            <div class="col-8 ">

                            </div>
                        </div>
                        <h3 class="mb-0">Food Details</h3>
                    </div>
                    @if (session()->has('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-items-center table-flush">
                        </div>
                        <thead class="thead-light">
                            <tr>
                                <th>Total Food Quantity</th>
                                <th>Distributed Quantity</th>
                                <th>Wasted Quantity</th>
                                <th>In stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- @forelse($foodlists as $food)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $food->foodlist->name }}</td>
                                    <td>.....</td>
                                    <td>{{ $food->total }}</td>
                                    <td>.....</td>
                                    <td>.....</td>
                                    <td>.....</td>
                                    {{-- <td>{{ $food->batch }}</td> --}}
                                    {{-- <td>
                                        <button button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target=".bd-example-modal-lg_{{ $food->id }}">Distribute Food</button>
                                        <button class="btn btn-secondary">Distribute Reports</button>
                                        <button class="btn btn-success">Wasted Food</button>
                                        <button class="btn btn-secondary">Wasted Reports</button>
                                    </td> --}}
                                {{-- </tr> --}}


                    {{-- </div>
                @empty
                    @endforelse --}}
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

            <!-- Table section -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>SL.No.</th>
                                <th>Date</th>
                                <th>Shed</th>
                                <th>Batch</th>
                                <th>To be delivered</th>
                                <th>Distributed Quantity</th>
                                <th>Description</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>.........</td>
                                <td>.........</td>
                                <td>.........</td>
                                <td>.........</td>
                                <td>.........</td>
                                <td>.........</td>
                            </tr>
                        </tbody>
                    </table>

                </form>
                </div>
            </div>
            <!-- End of Table section -->

        </div>
    </div>
</div>
<footer class="footer">
    <div class="row align-items-center justify-content-xl-between">
    </div>
</footer>
</div>
    {{-- <script>
        $(document).ready(function() {
            $('.selectpicker').selectpicker();
        });
    </script> --}}
@endsection
