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
                                @if (isset($vaccination_schedules))
                                    @foreach ($vaccination_schedules as $index => $schedule)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $schedule->title }}</td>
                                            <td>{{ $schedule->assignSheds->sum('assigned_quantity') }}</td>
                                            <td>{{ $schedule->assignSheds->sum('sale_quantity') }}</td>
                                            <td>{{ $schedule->assignSheds->sum('death_quantity') }}</td>
                                            <td>{{ $schedule->assignSheds->sum('instock_quantity') }}</td>
                                            <td>
                                                @if ($schedule->assignSheds->max('last_vaccine_issue_date'))
                                                    {{ $schedule->assignSheds->max('last_vaccine_issue_date') }}
                                                @else
                                                    No Vaccination Date
                                                @endif
                                            </td>

                                            <td>
                                                @if ($schedule->assignSheds->max('last_vaccinated'))
                                                    {{ $schedule->assignSheds->max('last_vaccinated') }}
                                                @else
                                                    No vaccinated yet
                                                @endif
                                            </td>

                                            <td>
                                                @if ($schedule->assignSheds->max('next_vaccination'))
                                                    {{ $schedule->assignSheds->max('next_vaccination') }}
                                                @else
                                                    No vaccination date
                                                @endif
                                            </td>

                                            <td>
                                                <a
                                                    href="{{ route('vaccine.schedule.details', ['shed_id' => $schedule->id]) }}">
                                                    <button class="btn btn-info btn-sm">Vaccine Schedule</button>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footers.auth')
@endsection
