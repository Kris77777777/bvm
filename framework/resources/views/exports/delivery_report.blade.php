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
        <tr>
            <th width="15">@lang('report.date')</th>
            <th width="15">@lang('report.truck')</th>
            <th width="15">@lang('report.station_name')</th>
            <th width="15">@lang('report.location_code')</th>
            @foreach($products as $product)
            <th width="15"><strong>{{ $product->name ?? '' }}</strong> @lang('report.delivery_amount')</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $delivery)
        <tr>
            <td>{{formatDate($delivery->delivery_date) ?? null }}</td>
            <td>{{$delivery->vehicle->vehicle_model ?? 'N/A' }}</td>
            <td>
                @foreach($delivery->orders->unique('customer_location_id') as $order)
                    <p>{{$order->location->name ?? 'N/A'}}</p>
                @endforeach
            </td>
            <td>
                @foreach($delivery->orders->unique('customer_location_id') as $order)
                    <p>{{$order->location->location_code ?? 'N/A'}}</p>
                @endforeach
            </td>
            @foreach($products as $product)
                @php
                    $total = 0;
                    foreach ($delivery->orders as $order) {
                        if ($order->product_id == $product->id) {
                            $total += $order->amount;
                        }
                    }
                @endphp
                <td>{{ $total }}</td>
            @endforeach
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>