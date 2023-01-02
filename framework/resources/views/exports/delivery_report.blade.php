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
    @forelse($data as $index => $order)
        <tr>
            <td>{{formatDate($order->delivery->delivery_date) ?? null }}</td>
            <td>{{$order->truck->vehicle_model ?? 'N/A' }}</td>
            <td>{{$order->location->name ?? 'N/A'}}</td>
            <td>{{$order->location->location_code ?? 'N/A'}}</td>
            @foreach($products as $product)
            <td>{{ $order->product_id == $product->id ? $order->amount : 0 }}</td>
            @endforeach
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>