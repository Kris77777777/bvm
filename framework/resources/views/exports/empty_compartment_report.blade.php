<table>
    <tr>
        <td colspan="5" align="center">Empty Compartment Report</td>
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
            <th>@lang('report.date')</th>
            <th>@lang('report.truck')</th>
            <th>@lang('report.capacity')</th>
            <th>@lang('report.customer_name')</th>
            <th>@lang('report.customer_location_code')</th>
            <th>@lang('report.total_delivery_volumn')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $order)
        <tr>
            <td width="15">{{ formatDate($order->delivery->delivery_date) ?? null }}</td>
            <td width="15">{{$order->truck->model ?? 'N/A'}}</td>
            <td width="15">{{$order->delivery->vehicle ? $order->delivery->vehicle->compartments->sum('amount') : 0}}</td>
            <td width="15">{{$order->customer->name ?? 'N/A'}}</td>
            <td width="15">{{$order->location->location_code ?? 'N/A'}}</td>
            <td width="15">{{$order->delivery->orders->sum('amount') ?? 0}}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>