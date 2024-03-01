@extends('layouts.app')
@section('admin_title')
    {{ __('Dashboard') }}
@endsection

@section('content')
    @if (!auth()->user()->hasRole('driver'))
        @include('layouts.headers.cards.general')
    @else
        @include('layouts.headers.cards.driver')
    @endif

    @if (
        (auth()->user()->hasRole('admin') && config('app.isft')) ||
            (auth()->user()->hasRole('owner') && in_array('drivers', config('global.modules', []))))
        <div class="container-fluid mt--7 mb-8">
            <div class="row">
                <div class="col-xl-12">
                    @include('drivers.map')
                </div>
            </div>
        </div>
    @endif
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <div class="card shadow">
                    <div class="card-header bg-transparent">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-muted ls-1 mb-1">{{ __('Performance') }}</h6>
                                <h2 class="mb-0">{{ __('Total orders') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Chart -->
                        @if (count($salesValue) > 0)
                            <div class="chart">
                                <canvas id="chart-orders" class="chart-canvas"></canvas>
                            </div>
                        @else
                            <p>{{ __('No orders right now!') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 mt-3">
                <div class="card card-stats mb-4 mb-xl-0">
                    <div class="card-body">
                        <div class="row">
                            <div id="example" class="table-responsive table table-striped">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light table-header">
                                        <tr>
                                            <th>Name</th>
                                            <th>Quantity</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                Total Supplier
                                            </td>
                                            <td>{{ $totalSuppliers ?? '' }}</td>
                                            <td>
                                                <a href="{{ route('supplier.index') }}"><button class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i> View</button></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Total Clients
                                            </td>
                                            <td>{{ $totalClients ?? '' }}</td>
                                            <td>
                                                <a href="{{ route('client.index') }}"><button class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i> View</button></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Total Staff
                                            </td>
                                            <td>{{ $totalStaffs ?? '' }}</td>
                                            <td>
                                                <a href="{{ route('staff.index') }}"><button class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i> View</button></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Total Shed
                                            </td>
                                            <td>{{ $totalSheds ?? '' }}</td>
                                            <td>
                                                <a href="{{ route('shed.index') }}"><button class="btn btn-info btn-sm">
                                                        <i class="fas fa-eye"></i> View</button></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-6 mb-5 mb-xl-0 mt-3">
                <div class="card bg-gradient-default shadow">
                    <div class="card-header bg-transparent">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="text-uppercase text-light ls-1 mb-1">{{ __('Overview') }}</h6>
                                <h2 class="text-white mb-0">{{ __('Sales value') }}</h2>
                            </div>

                        </div>
                    </div>
                    <script>
                        var salesValue = @json($salesValue);
                        var monthLabels = @json($monthLabels);

                        totalOrders = [];
                        salesValues = [];
                        costValues = [];
                        for (const key in salesValue) {

                            totalOrders.push(salesValue[key].totalPerMonth);
                            salesValues.push(salesValue[key].sumValue);
                            if (salesValue[key].costValue) {
                                costValues.push(salesValue[key].costValue);
                            } else {
                                costValues.push(0);
                            }
                        }
                    </script>

                    <div class="card-body">
                        <!-- Chart -->
                        @if (count($salesValue) > 0)
                            <div class="chart">
                                <!-- Chart wrapper -->
                                <canvas id="chart-sales" class="chart-canvas"></canvas>
                            </div>
                        @else
                            <p class="text-white">{{ __('No sales right now!') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 mt-3">
                <div class="card card-stats mb-4 mb-xl-0">
                    <div class="card-body">
                        <div class="row">
                            <div id="example" class="table-responsive table table-striped">
                                <table class="table align-items-center table-flush">
                                    <thead class="thead-light table-header">
                                        <tr>
                                            <th>Food Name</th>
                                            <th>Total Purchased</th>
                                            <th>Distribute</th>
                                            <th>Wasted</th>
                                            <th>In Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($food)
                                            @foreach ($food as $item)
                                                <tr>
                                                    <td>{{ optional($item->foodlist)->name }}</td>
                                                    <td>{{ $item->total . '.' . optional($item->foodlist->unit)->name }}
                                                    </td>
                                                    <td>{{ $item->totalDistributed }}</td>
                                                    <td>{{ $item->totalwasted }}</td>
                                                    <td>{{ $item->inStock }}
                                                        <strong>{{ optional($item->foodlist->unit)->name }}</strong></td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                {{ $food->links() }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('topjs')
    <script src="{{ asset('argon') }}/vendor/chart.js/dist/Chart.min.js"></script>
    <script src="{{ asset('argon') }}/vendor/chart.js/dist/Chart.extension.js"></script>
@endsection
@push('js')




    @if (
        (auth()->user()->hasRole('admin') && config('app.isft')) ||
            (auth()->user()->hasRole('owner') && in_array('drivers', config('global.modules', []))))
        <!-- Live orders -->
        <script src="{{ asset('custom') }}/js/liveorders.js"></script>

        <!-- Google Map -->
        <script async defer
            src="https://maps.googleapis.com/maps/api/js?libraries=geometry,drawing&callback=initDriverMap&key=<?php echo config('settings.google_maps_api_key'); ?>">
        </script>

        <script type="text/javascript">
            var map = null;
            var clientsAndDriverMarkers = [];

            function initDriverMap() {
                map = new google.maps.Map(document.getElementById('map_location'), {
                    center: {
                        lat: 40.7128,
                        lng: -74.006
                    },
                    zoom: 15
                });
                getRestorants();
            }

            function getRestorants() {

                var infowindow = new google.maps.InfoWindow();

                const image = "/custom/img/pin_restaurant.svg";

                var bounds = new google.maps.LatLngBounds();

                var link = '/restaurantslocations';
                axios.get(link).then(function(response) {


                    response.data.restaurants.forEach(restaurant => {

                        /**
                         *  Restaurant Marker
                         **/
                        var restoMarker = new google.maps.Marker({
                            position: new google.maps.LatLng(parseFloat(restaurant.lat), parseFloat(
                                restaurant.lng)),
                            animation: google.maps.Animation.DROP,
                            map,
                            title: restaurant.name,
                            icon: image,
                            color: "red"
                        });

                        restoMarker.addListener("click", () => {
                            var content = "<a href=\"/orders?restorant_id=" + restaurant.id +
                                "\"><strong>" + restaurant.name + "</strong></a>";
                            infowindow.setContent(content);
                            infowindow.open({
                                anchor: restoMarker,
                                map,
                                shouldFocus: false,
                            });
                        });
                        bounds.extend(restoMarker.position);
                    });

                    map.fitBounds(bounds);

                    getDriverOrders();
                    setInterval(() => {
                        getDriverOrders();
                    }, 20000);

                });
            }


            function getDriverOrders() {

                var infowindow = new google.maps.InfoWindow();

                const image = "/custom/img/pin_driver.svg";

                var link = '/driverlocations';



                for (let i = 0; i < clientsAndDriverMarkers.length; i++) {
                    clientsAndDriverMarkers[i].setMap(null);
                }
                clientsAndDriverMarkers = [];


                axios.get(link).then(function(response) {



                        response.data.drivers.forEach(driver => {


                            if (driver.lat != null) {


                                /**
                                 *  Driver Marker
                                 **/
                                var driverMarker = new google.maps.Marker({
                                    position: new google.maps.LatLng(parseFloat(driver.lat), parseFloat(
                                        driver.lng)),
                                    map,
                                    title: driver.name,
                                    icon: image,
                                    color: "red"
                                });
                                clientsAndDriverMarkers.push(driverMarker);
                                google.maps.event.addListener(driverMarker, 'click', (function(driverMarker, i) {
                                    var content = "<a href=\"/orders?driver_id=" + driver.id + "\">" +
                                        driver.name + "</a>";
                                    content += "<br />";
                                    content += "Orders: " + driver.driverorders.length;
                                    content += "<br />";
                                    content += "---------";
                                    content += "<br />";
                                    driver.driverorders.forEach(order => {
                                        content += "Order <a href=\"/orders/" + order.id +
                                            "\">#" + order.id +
                                            "</a> <a href=\"/orders?restorant_id=" + order
                                            .restorant_id + "\"><strong>" + order.restorant
                                            .name + "</strong></a>";
                                        content += "<br />";
                                    });
                                    content += "---------";
                                    content += "<br />";
                                    return function() {
                                        infowindow.setContent(content);
                                        infowindow.open(map, driverMarker);
                                    }
                                })(driverMarker, i));


                                /**
                                 *  Driver Path
                                 **/
                                var driverPathCoordinates = [];
                                driver.paths.forEach(path => {
                                    driverPathCoordinates.push({
                                        lat: parseFloat(path.lat),
                                        lng: parseFloat(path.lng)
                                    });
                                });
                                driverPathCoordinates.push({
                                    lat: parseFloat(driver.lat),
                                    lng: parseFloat(driver.lng)
                                });

                                const driverPath = new google.maps.Polyline({
                                    path: driverPathCoordinates,
                                    geodesic: true,
                                    strokeColor: "#0000FF",
                                    strokeOpacity: 1.0,
                                    strokeWeight: 2,
                                });
                                driverPath.setMap(map);



                                /**
                                 *  Driver orders - if any
                                 * */
                                driver.driverorders.forEach(order => {


                                    //The restaurant
                                    var restaurantMarker = new google.maps.Marker({
                                        position: new google.maps.LatLng(parseFloat(order.restorant
                                            .lat), parseFloat(order.restorant.lng)),
                                        title: order.restorant.name,
                                        color: "red"
                                    });
                                    bounds.extend(restaurantMarker.position);

                                    //The Client
                                    var clientMarker = new google.maps.Marker({
                                        position: new google.maps.LatLng(parseFloat(order.address
                                            .lat), parseFloat(order.address.lng)),
                                        title: order.address.address,
                                        map,
                                        icon: "/custom/img/pin_client.svg",
                                        color: "red"
                                    });
                                    bounds.extend(clientMarker.position);
                                    clientsAndDriverMarkers.push(clientMarker);

                                    google.maps.event.addListener(clientMarker, 'click', (function(
                                        clientMarker, i) {
                                        var content = "Order <a href=\"/orders/" + order.id +
                                            "\">#" + order.id +
                                            "</a> <a href=\"/orders?restorant_id=" + order
                                            .restorant_id + "\"><strong>" + order.restorant
                                            .name + "</strong></a>";
                                        content +=
                                            "<br />Address <a href=\"/orders?client_id=" + order
                                            .client_id + "\"><strong>" + order.address.address +
                                            "</strong></a>";

                                        return function() {
                                            infowindow.setContent(content);
                                            infowindow.open(map, clientMarker);
                                        }
                                    })(clientMarker, i));


                                    var driverPathToClientCoordinates = [];

                                    //Create new paths, to indicate, from driver, to restaurant if order is not picked up
                                    if (order.laststatus[0].pivot.status_id < 6) {

                                        //Only if this order is not yet picked up
                                        var driverPathToRestaurantCoordinates = [];

                                        driverPathToRestaurantCoordinates.push({
                                            lat: parseFloat(driver.lat),
                                            lng: parseFloat(driver.lng)
                                        });
                                        driverPathToRestaurantCoordinates.push({
                                            lat: parseFloat(order.restorant.lat),
                                            lng: parseFloat(order.restorant.lng)
                                        });
                                        driverPathToClientCoordinates.push({
                                            lat: parseFloat(order.restorant.lat),
                                            lng: parseFloat(order.restorant.lng)
                                        });

                                        const driverPathToResto = new google.maps.Polyline({
                                            path: driverPathToRestaurantCoordinates,
                                            geodesic: true,
                                            strokeColor: "#FF6000",
                                            strokeOpacity: 1.0,
                                            strokeWeight: 2,
                                        });
                                        driverPathToResto.setMap(map);
                                    } else {
                                        driverPathToClientCoordinates.push({
                                            lat: parseFloat(driver.lat),
                                            lng: parseFloat(driver.lng)
                                        });
                                    }



                                    //Complete path to client
                                    driverPathToClientCoordinates.push({
                                        lat: parseFloat(order.address.lat),
                                        lng: parseFloat(order.address.lng)
                                    });

                                    const driverPathToClient = new google.maps.Polyline({
                                        path: driverPathToClientCoordinates,
                                        geodesic: true,
                                        strokeColor: "#FF6000",
                                        strokeOpacity: 1.0,
                                        strokeWeight: 2,
                                    });
                                    driverPathToClient.setMap(map);
                                });

                            }
                        });
                    })
                    .catch(function(error) {});
            };
        </script>
    @endif
@endpush
