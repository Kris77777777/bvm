@if(checkUserPermission($user_per, 'product-stock-qty-status-read'))
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success collapsed-card">
                <div class="card-header">
                    <h3 class="card-title">
                        Products Stock Qty Status
                        <span class="pull-right" style="cursor: pointer;" data-widget="collapse" data-toggle="tooltip" title="" data-original-title="Collapse">
                            <i class="fa fa-chevron-down"></i></span>
                    </h3>
                </div>
                <div class="card-body table-responsive" style="display: none;">
                    <div class="row">
                        @foreach($products as $product)
                            <div class="col-lg-4 col-xs-6">
                                <a href="{{ url('product/'. $product->id . '/edit') }}" style="color:black">
                                    <div class="info-box" style="background: #ebecec">
                                        <img src="{{ $product->image ? asset($product->image) : asset("img/no-user.jpg")}}" alt="" style="width: 134px; height: 130px">
                                        <div class="info-box-content" style="margin-left: 10px">
                                            <span class="info-box-text text-center" style=" display: block;"><b>{{ $product->name }}</b></span>
                                            <span class="info-box-text" style="white-space: pre-line; display: inline;">
                                                Physical stock: <b>{{ number_format($product->qty,'2','.',',') }}</b>
                                                Stock Booked for Delivery: <b>{{ number_format($product->booked_qty,'2','.',',') }}</b>
                                                Available stock: <b>{{ number_format($product->available_qty,'2','.',',') }}</b>
                                                Reserve stock: <b>{{ number_format($product->reserve_qty,'2','.',',') }}</b>
                                                Physical Stock Adjustment: <b>{{number_format($product->inventory_trackings->sum('qty'),'2','.',',')}}</b>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

                                                <!-- Stock Booked for Delivery : <b>{{ number_format($product->qty + $product->inventory_trackings->sum('qty'),'2','.',',') }}</b> -->

@if(checkUserPermission($user_per, 'vehicles-&-compartments-availability-status-read'))
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success @if(!request('show_collapsed_vehicle')) collapsed-card @endif">
                <div class="card-header">
                    <h3 class="card-title">
                        Vehicles & Compartments Availability Status

                        @if(!request('show_all_vehicles'))
                            <a href="{{url()->current() . '?show_collapsed_vehicle=true&show_all_vehicles=true'}}" class="mr-5 btn btn-info">Show Free</a>
                        @else
                            <a href="{{url()->current() . '?show_collapsed_vehicle=true'}}" class="mr-5 btn btn-info">Show All</a>
                        @endif

                        <span class="pull-right" style="cursor: pointer;" data-widget="collapse" data-toggle="tooltip" title="" data-original-title="Collapse">
                            <i class="fa fa-chevron-down"></i></span>
                    </h3>
                </div>
                <div class="card-body table-responsive" style="@if(!request('show_collapsed_vehicle')) display: none; @endif">
                    <div class="row">
                        <div class="card-body table-responsive">
                            <table class="table" style="padding-bottom: 25px">
                                <thead class="thead-inverse">
                                <tr>
                                    <th>No</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>capacity</th>
                                    @foreach($vehicles->first()->compartments ?? [] as $compartment)
                                        <th>Compartment {{ $loop->iteration }}</th>
                                    @endforeach
                                    <th>Availability</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($vehicles as $vehicle)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vehicle->license_plate }}</td>
                                        <td>{{ $vehicle->driver->driver->name ?? null }}</td>
                                        <td>{{number_format($vehicle->compartments->sum('amount'),'2','.',',') }}</td>
                                        @foreach($vehicles->first()->compartments as $index => $compartment)
                                            <th>
                                                @if(isset($vehicle->compartments[$index]))
                                                    @if($vehicle->compartments[$index]->is_booked)
                                                        <i class="fa fa-times" style="color: red"></i>
                                                    @endif
                                                    {{number_format($vehicle->compartments[$index]->amount,'2','.',',')}}
                                                @endif
                                            </th>
                                        @endforeach
                                        <th>
                                            {{-- @if($vehicle->compartments->where('is_booked', 1)->count() && $vehicle->compartments->count() === $vehicle->compartments->where('is_booked', 1)->count())
                                                <i class="fa fa-lg fa-times" style="color: red"></i>
                                            @else
                                                <i class="fa fa-lg fa-check" style="color: green"></i>
                                            @endif --}}
                                            <i class="fa fa-lg fa-check" style="color: green"></i>
                                        </th>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif