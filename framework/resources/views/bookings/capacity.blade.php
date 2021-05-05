</div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">@lang('fleet.compartment')</h4>
            </div>
            <div class="card-body row form-group">
                <div class="col-md-6">
                    <label for="from_capacity">From Capacity</label>
                    <input type="number" 
                        id="from_capacity"
                        class="form-control"
                        data-vv-as="Fuel for Mission"
                        v-model="data.from_capacity"
                        name="from_capacity"
                        min="0"/>
                </div>

                <div class="col-md-6">
                    <label for="to_capacity">To Capacity</label>
                    <input type="number" 
                        id="to_capacity"
                        class="form-control"
                        data-vv-as="Fuel for Mission"
                        v-model="data.to_capacity"
                        name="to_capacity"
                        min="0"/>
                </div>
            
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
                                            <td>{{ number_format($vehicle->compartments->sum('amount'),'2','.',',') }}</td>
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