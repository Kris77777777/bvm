<table>
    <tr>
        <td colspan="5" align="center">Delivery Report</td>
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
        @php
            $all_locations = [];
            $all_customers = [];
            foreach ($data as $delivery) {
                $count_location = count($delivery->orders->unique('customer_location_id'));
                $count_customer = count($delivery->orders->unique('customer'));
                $all_locations[] = $count_location;
                $all_customers[] = $count_customer;
            }
            $max_count_locations = max($all_locations);
            $max_count_customers = max($all_customers);
        @endphp
        <tr>
            <th width="15">@lang('report.date')</th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="15">@lang('report.location_code') ({{ $i + 1 }})</th>
            @endfor
            <th width="15">@lang('report.truck')</th>
            <th width="15">@lang('report.driver')</th>
            <th width="15">@lang('report.second_driver')</th>
            @for ($i = 0; $i < $max_count_customers; $i++)
                <th width="15">@lang('fleet.customer') ({{ $i + 1 }})</th>
            @endfor
            <th width="15">@lang('fleet.distance')</th>
            <th width="15">@lang('report.fuel_for_mission')</th>
            <th width="15">@lang('report.mission_allowance')</th>
            <th width="15">@lang('report.fuel_for_in_city')</th>
            <th width="15">@lang('report.fuel_for_pump')</th>
            <th width="15">@lang('report.second_driver_mission_allowance')</th>
            @for ($i = 0; $i < $max_count_customers; $i++)
                <th width="15">@lang('report.customer_phone_number') ({{ $i + 1 }})</th>
            @endfor
            <th width="15">@lang('report.delivery_date')</th>
            <th width="15">@lang('fleet.expected_delivery_date')</th>
            <th width="15">@lang('report.seal_number')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $delivery)
        <tr>
            <td>{{formatDate($delivery->created_at) ?? null }}</td>
            @foreach($delivery->orders->unique('customer_location_id') as $order)
                <td><p>{{$order->location->name ?? 'N/A'}}</p></td>
            @endforeach
            @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                    <td>N/A</td>
                @endfor
            @endif
            <td>{{$delivery->vehicle->vehicle_model ?? 'N/A' }}</td>
            <td>{{$delivery->driver->name ?? 'N/A' }}</td>
            <td>{{$delivery->second_driver->name ?? 'N/A' }}</td>
            @foreach($delivery->orders->unique('customer') as $order)
                <td><p>{{$order->customer->name ?? 'N/A'}}</p></td>
            @endforeach
            @if (count($delivery->orders->unique('customer')) < $max_count_customers)
                @for ($i = 0; $i < ($max_count_customers - count($delivery->orders->unique('customer'))); $i++)
                    <td>N/A</td>
                @endfor
            @endif
            @php
                foreach ($delivery->orders->unique('customer_location_id') as $order) {
                    if ($order->location->max('distance')) {
                        $distance = $order->location->max('distance');
                    }
                };
            @endphp
            <td>{{ $distance }}</td>
            <td>{{ $delivery->fuel_for_mission ?? '0' }}</td>
            <td>{{ $delivery->mission_allowance ?? '0.00' }}</td>
            <td>{{ $delivery->fuel_for_in_city ?? '0' }}</td>
            <td>{{ $delivery->fuel_for_pump ?? '0' }}</td>
            <td>{{ $delivery->second_driver_mission_allowance ?? '0.00' }}</td>
            @foreach($delivery->orders->unique('customer') as $order)
                <td><p>{{$order->customer->phone_number ?? 'N/A'}}</p></td>
            @endforeach
            @if (count($delivery->orders->unique('customer')) < $max_count_customers)
                @for ($i = 0; $i < ($max_count_customers - count($delivery->orders->unique('customer'))); $i++)
                    <td>N/A</td>
                @endfor
            @endif
            <td>{{ formatDate($delivery->delivery_date) ?? 'N/A' }}</td>
            <td>{{ $delivery->expect_complete_delivery_date != null ? formatDate($delivery->expect_complete_delivery_date) : 'N/A' }}</td>
            <td>{{ $delivery->seal_number != null ? $delivery->seal_number : 'N/A' }}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>