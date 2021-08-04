<table>
    <thead>
        <tr>
            <th><strong>@lang('report.from_date')<strong></th>
            <th><strong>@lang('report.to_date')</strong></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $from_date ?? '' }}</td>
            <td>{{ $to_date ?? '' }}</td>
        </tr>
    </tbody>
</table>
<br/>

<table>
    <thead>
        <tr>
            <th>@lang('report.date')</th>
            <th>@lang('report.customer_name')</th>
            <th>@lang('report.customer_type')</th>
            <th>@lang('report.wholesaler')</th>
            <th>@lang('report.station')</th>
            <th>@lang('report.province')</th>
            <th>@lang('report.customer_location_code')</th>
            <th>@lang('report.truck')</th>
            <th>@lang('report.driver')</th>
            @foreach($products as $product)
            <th><strong>{{ $product->name ?? '' }}</strong> @lang('report.delivery_amount')</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $order)
        <tr>
            <td>{{ formatDate($order->delivery->delivery_date) ?? null }}</td>
            <td>{{$order->customer->name ?? ''}}</td>
            <td>
                {{$order->customer->customer_type == 'individual_customer' ? 'Individual' : 'Entity'}}
            </td>
            <td>{{$order->customer->wholesaler_name ?? ''}}</td>
            <td>{{$order->location->name ?? 'N/A'}}</td>
            <td>{{$order->customer->province->name ?? 'N/A'}}</td>
            <td>{{$order->location->location_code ?? 'N/A'}}</td>
            <td>{{$order->truck->model ?? 'N/A'}}</td>
            <td>{{$order->driver->name ?? 'N/A'}}</td>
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