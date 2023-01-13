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
            $all_product_ids = [];
            foreach ($data as $delivery) {
                $count_location = count($delivery->orders->unique('customer_location_id'));
                $all_locations[] = $count_location;
                $product_ids = $delivery->orders->pluck('product_id')->toArray();
                $all_product_ids = array_merge($all_product_ids, $product_ids);
            }
            $max_count_locations = max($all_locations);
            $existed_orders = $products->whereIn('id', $all_product_ids);
        @endphp
        <tr>
            <th width="15">@lang('report.date')</th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="15">@lang('report.location_code') ({{ $i + 1 }})</th>
            @endfor
            <th width="15">@lang('report.truck')</th>
            <th width="15">@lang('report.driver')</th>
            <th width="15">@lang('report.second_driver')</th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="15">@lang('fleet.customer') ({{ $i + 1 }})</th>
            @endfor
            @foreach($existed_orders as $product)
                @for ($i = 0; $i < $max_count_locations; $i++)
                    <th width="15"><strong>{{ $product->name ?? '' }}</strong> ({{ $i + 1 }})</th>
                @endfor
                <th width="15"><strong>{{ $product->name ?? '' }}</strong> (@lang('fleet.total'))</th>
            @endforeach
            <th width="15">@lang('fleet.distance')</th>
            <th width="15">@lang('report.fuel_for_mission')</th>
            <th width="15">@lang('report.mission_allowance')</th>
            <th width="15">@lang('report.fuel_for_in_city')</th>
            <th width="15">@lang('report.fuel_for_pump')</th>
            <th width="15">@lang('report.second_driver_mission_allowance')</th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="15">@lang('report.customer_phone_number') ({{ $i + 1 }})</th>
            @endfor
            <th width="15">@lang('fleet.expected_delivery_date')</th>
            <th width="15">@lang('report.delivery_date')</th>
            <th width="15">@lang('report.seal_number')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $delivery)
        <tr>
            <td>{{ formatDate($delivery->delivery_date) ?? 'N/A' }}</td>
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
            @foreach($delivery->orders->unique('customer_location_id') as $order)
                <td><p>{{$order->customer->name ?? 'N/A'}}</p></td>
            @endforeach
            @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                    <td>N/A</td>
                @endfor
            @endif
            @foreach($existed_orders as $product)
                @php
                    $total = 0;
                    $index = 0;
                @endphp
                @foreach($delivery->orders->unique('customer_location_id') as $order)
                    @php
                        if ($order->product_id == $product->id) {
                            $index += 1;
                            $total += $order->amount;
                        }
                    @endphp
                    @if ($order->product_id == $product->id)
                        <td>{{ number_format($order->amount, 2) }}</td>
                    @endif
                @endforeach
                @for ($i = 0; $i < ($max_count_locations - $index); $i++)
                    <td>0.00</td>
                @endfor
                <td>{{ number_format($total, 2) }}</td>
            @endforeach
            @php
                foreach ($delivery->orders->unique('customer_location_id') as $order) {
                    if ($order->location->max('distance')) {
                        $distance = $order->location->max('distance');
                    }
                };
            @endphp
            <td>{{ $distance + $delivery->additional_km ?? '0' }}</td>
            <td>{{ $delivery->fuel_for_mission ?? '0' }}</td>
            <td>{{ $delivery->mission_allowance + $delivery->additional_mission_allowance ?? '0.00' }}</td>
            <td>{{ $delivery->fuel_for_in_city ?? '0' }}</td>
            <td>{{ $delivery->fuel_for_pump ?? '0' }}</td>
            <td>{{ $delivery->second_driver_mission_allowance ?? '0.00' }}</td>
            @foreach($delivery->orders->unique('customer') as $order)
                <td><p>{{$order->customer->phone_number ?? 'N/A'}}</p></td>
            @endforeach
            @if (count($delivery->orders->unique('customer')) < $max_count_locations)
                @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer'))); $i++)
                    <td>N/A</td>
                @endfor
            @endif
            <td>{{ $delivery->expect_complete_delivery_date != null ? formatDate($delivery->expect_complete_delivery_date) : 'N/A' }}</td>
            <td>{{ formatDate($delivery->expect_return_date) ?? 'N/A' }}</td>
            <td>{{ $delivery->seal_number != null ? $delivery->seal_number : 'N/A' }}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>