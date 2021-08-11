<table>
    <tr>
        <td colspan="5" align="center">Booking Report</td>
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
            <th>@lang('report.truck')</th>
            <th>@lang('report.capacity')</th>
            <th>@lang('report.customer_name')</th>
            <th>@lang('report.customer_location_code')</th>
            <th>@lang('report.booking_date')</th>
            <th>@lang('report.cancellation_date')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $order)
        <tr>
            <td width="15">{{ $order->booking ? $order->booking->vehicle->model : '' }}</td>
            <td width="15">{{ $order->amount ?? 0 }}</td>
            <td width="15">{{ $order->customer->name ?? '' }}</td>
            <td width="15">{{ $order->location->location_code ?? '' }}</td>
            <td width="15">{{ formatDate($order->booking->booking_date ?? '') }}</td>
            <td width="15">{{ formatDateTime($order->booking->cancelled_date ?? '') }}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>