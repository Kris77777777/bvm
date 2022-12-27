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
            <th>@lang('report.booking_date')</th>
            <th>@lang('report.cancellation_date')</th>
            <th>@lang('report.customer_name')</th>
            <th>@lang('report.customer_location_code')</th>
            <th>@lang('report.capacity')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $booking)
        <tr>
            <td class="15">{{ $booking->vehicle->model ?? 'N/A' }}</td>
            <td class="15">{{ formatDate($booking->booking_date ?? '') }}</td>
            <td class="15">{{ formatDateTime($booking->cancelled_date ?? '') }}</td>
            <td width="15">
                    @foreach($booking->orders as $order)
                        <p>{{ $order->customer->name ?? '' }}</p>
                    @endforeach
            </td>
            <td width="15">
                    @foreach($booking->orders as $order)
                        <p>{{ $order->location->location_code ?? 'N/A' }}</p>
                    @endforeach
            </td>
            <td class="15">{{ $booking->orders->sum('amount') ?? 0 }}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>