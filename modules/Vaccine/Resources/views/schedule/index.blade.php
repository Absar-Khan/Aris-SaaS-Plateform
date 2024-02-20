@extends('layouts.app', ['title' => __('Vaccine | Livestock')])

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
</style>

@section('content')
    <div class="header bg-gradient-primary pb-8 pt-5 pt-md-8">
    </div>
    <div class="container-fluid mt--7">
        <div class="row mb-4">

        </div>

        <div class="row">
            <div class="col">
                <div class="card shadow">

                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Shed Lists</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                    </div>

                    <div id="example" class="table-responsive table table-striped">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light table-header">
                                <tr>
                                    <th>SL.NO</th>
                                    <th>Sheds</th>
                                    <th>Assigned Livestock (Pcs)</th>
                                    <th>Sold (pcs)</th>
                                    <th>Death (Pcs)</th>
                                    <th>In stock (Pcs)</th>
                                    <th>Last Vaccine Issue Date</th>
                                    <th>Last Vaccinated</th>
                                    <th>Next Vaccination</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @if (isset($shed_assigns))
                                    @foreach ($shed_assigns as $index => $shed_assign)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{!! '<strong>' . $shed_assign->shed->sh_no . ':</strong>' . $shed_assign->shed->title !!}</td>
                                            <td>{{ $shed_assign->total_assigned_quantity }}</td>
                                            <td>{{ $shed_assign->total_sale_quantity }}</td>
                                            <td>{{ $shed_assign->total_death_quantity }}</td>
                                            <td>{{ $shed_assign->total_instock_quantity }}</td>
                                            <td class="table_text_middle ">
                                                <span class="button bg-success-light">{{ $shed_assign->shed_count }}</span>
                                            </td>

                                            <td>
                                                <a
                                                    href="{{ route('shed.death.show', ['sh_id' => $shed_assign->shed_id]) }}">
                                                    <button class="btn btn-info btn-sm">Death Details</button>
                                                </a>
                                        </tr>
                                    @endforeach
                                @endif --}}

                                <tr class="odd">
                                    <td class=" "> 1</td>
                                    <td class=" "> <strong>0001:</strong> Ilorin 1</td>
                                    <td class=" ">
                                        71 </td>
                                    <td class=" ">
                                        40 </td>
                                    <td class=" ">
                                        10 </td>
                                    <td class=" ">21 </td>
                                    <!-- Next Vaccination Day in shed -->
                                    <td class=" ">
                                        No Vaccination Date </td>

                                    <!-- Last Vaccine Issued by shed -->
                                    <td class=" ">
                                        No Vaccinated Yet </td>

                                    <!-- Next Vaccination Day in shed -->
                                    <td class=" ">
                                        <span class="badge bg-primary-light">05-04-2024, Friday </span>
                                    </td>


                                    <td class=" ">
                                        <a href="{{ route('vaccine.schedule.details') }}">
                                            <button class="btn btn-info btn-sm"><i class="fa fa-eye"></i>Vaccine
                                                Schedule</button>
                                        </a>
                                    </td>
                                </tr>

                                <tr class="odd">
                                    <td class=" "> 1</td>
                                    <td class=" "> <strong>0001:</strong> Ilorin 1</td>
                                    <td class=" ">
                                        71 </td>
                                    <td class=" ">
                                        40 </td>
                                    <td class=" ">
                                        10 </td>
                                    <td class=" ">21 </td>
                                    <!-- Next Vaccination Day in shed -->
                                    <td class=" ">
                                        No Vaccination Date </td>

                                    <!-- Last Vaccine Issued by shed -->
                                    <td class=" ">
                                        No Vaccinated Yet </td>

                                    <!-- Next Vaccination Day in shed -->
                                    <td class=" ">
                                        <span class="badge bg-primary-light">05-04-2024, Friday </span>
                                    </td>


                                    <td class=" ">
                                        <a href="#">
                                            <button class="btn btn-info btn-sm"><i class="fa fa-eye"></i>Vaccine
                                                Schedule</button>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footers.auth')
@endsection
