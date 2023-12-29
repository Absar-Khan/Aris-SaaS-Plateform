@extends('layouts.app', ['title' => __('Shed | Livestock')])

@section('admin_title')
    {{ __('Shed Lists') }}
@endsection

<style>
    .bg-success-light {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .btn-danger {
        color: white;
    }

    .card-body.hoverable:hover {
        background-color: #f8f9fa;
        /* Change the background color on hover */
    }
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">

                        <div class="card-body hoverable">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>Total Purchased (P)</td>
                                        <td>12913</td>
                                    </tr>
                                    <tr>
                                        <td>Reproduction Quantity (P)</td>
                                        <td>3334439</td>
                                    </tr>
                                    <tr>
                                        <td>Assigned to Shed (P)</td>
                                        <td>3347240</td>
                                    </tr>
                                    <tr>
                                        <td>Total Unassigned (P)</td>
                                        <td>112</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <br>

                        <div class="card-body">
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th scope="col">Livestock Name</th>
                                        <th scope="col">Livestock Variant</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Assigned to Shed</th>
                                        <th scope="col">Available</th>
                                        <th scope="col">Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($livestocks))
                                        @foreach ($livestocks as $livestock)
                                            @if ($livestock->variants->count() > 0)
                                                @foreach ($livestock->variants as $variant)
                                                    <tr>
                                                        @if ($loop->first)
                                                            <td rowspan="{{ $livestock->variants->count() }}">
                                                                {{ $livestock->name }}
                                                            </td>
                                                        @endif
                                                        <td>{{ $variant->title }}</td>

                                                        {{-- Total Quantity --}}
                                                        <td>
                                                            @php
                                                                $totalQuantity = $variant->purchased->sum('quantity');
                                                            @endphp

                                                            @if ($totalQuantity > 0)
                                                                {{ $totalQuantity }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>

                                                        {{-- Total Assigned Quantity --}}
                                                        <td>
                                                            @php
                                                                $totalAssignedQuantity = $variant->assigned->sum('quantity');
                                                            @endphp

                                                            @if ($totalAssignedQuantity > 0)
                                                                {{ $totalAssignedQuantity }}
                                                            @else
                                                                0
                                                            @endif
                                                        </td>

                                                        {{-- Available Quantity --}}
                                                        <td>
                                                            @php
                                                                $availableQuantity = $totalQuantity - $totalAssignedQuantity;
                                                            @endphp

                                                            @if ($availableQuantity > 0)
                                                                {{ $availableQuantity }}
                                                            @else
                                                                0
                                                            @endif
                                                        </td>

                                                        {{-- Options --}}
                                                        <td>
                                                            @if ($availableQuantity > 0)
                                                                <a href="#" class="btn btn-info btn-sm" data-toggle="modal"
                                                                    data-target="#AssignShedModal_{{ $variant->id }}">Assign</a>
                                                            @else
                                                                <button class="btn btn-success btn-sm" disabled>Done</button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td>{{ $livestock->name }}</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td>-</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-responsive">
                                <thead>
                                    <tr>
                                        <th scope="col">SL. No.SL.</th>
                                        <th scope="col">Assigned Date</th>
                                        <th scope="col">Livestocks</th>
                                        <th scope="col">Variant</th>
                                        <th scope="col">Assigned Quantity</th>
                                        <th scope="col">Shed</th>
                                        <th scope="col">Batch</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Table content for the right column -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footers.auth')
@endsection
