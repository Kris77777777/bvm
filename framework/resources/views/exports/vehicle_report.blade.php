<table>
    <tr>
        <td colspan="5" align="center">Vehicle Report</td>
    </tr>
    <tr>
        <td>@lang('report.from_date')</td>
        <td colspan="3">{{ $from_date ?? '' }}</td>
    </tr>
    <tr>
        <td>@lang('report.to_date')</td>
        <td colspan="3">{{ $to_date ?? '' }}</td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th>@lang('report.model')</th>
            <th>@lang('report.brand')</th>
            <th>@lang('report.manufacturing_year')</th>
            <th>@lang('report.capacity')</th>
            <th>@lang('report.frame_number')</th>
            <th>@lang('report.engine_number')</th>
            <th>@lang('report.pump_build_in')</th>
            <th>@lang('report.semi_plate_number')</th>
            <th>@lang('report.mileage')</th>
            <th>@lang('report.max_delivery_distance')</th>
            @foreach($compartments as $compartment)
                <th>{{ $compartment->name ?? '' }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $vehicle)
        <tr>
            <td class="td">{{$vehicle->model ?? ''}}</td>
            <td class="td">{{$vehicle->brand ?? ''}}</td>
            <td class="td">{{$vehicle->vehicle_made_year ?? ''}}</td>
            <td class="td">{{$vehicle->compartments ? $vehicle->compartments->sum('amount') : 0}}</td>
            <td class="td">{{$vehicle->frame_number ?? ''}}</td>
            <td class="td">{{$vehicle->engine_number ?? ''}}</td>
            <td class="td">
                @if($vehicle->pump_built_in)
                    Yes
                @else 
                    No
                @endif
            </td>
            <td class="td">{{$vehicle->semitrailer_plate_number ?? 'N/A'}}</td>
            <td class="td">{{$vehicle->mileage ?? ''}}</td>
            <td class="td">{{ $vehicle->maximum_delivery_distance ?? '' }}</td>
            @foreach($compartments as $compartment)
                <td>{{ ($vehicle->id == $compartment->vehicle_id) ? $compartment->amount : '' }}</td>
            @endforeach
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>