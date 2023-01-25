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
            <th>@lang('fleet.booking_id')</th>
            <th>@lang('report.truck')</th>
            <th>@lang('report.booking_date')</th>
            <th>@lang('report.cancellation_date')</th>
            <th>@lang('report.customer_name')</th>
            <th>@lang('report.customer_location_code')</th>
            @foreach($products as $product)
                <th>@lang('fleet.total') {{ $product->name ?? '' }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $order)
        <tr>
            <td width="15" style="text-align: left">
                @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                    <p>{{ $booking ? $booking->id : '' }}</p>
                @endforeach
            </td>
            <td width="15" style="text-align: left">
                @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                    <p>{{ $booking ? $booking->vehicle->vehicle_compartment : '' }}</p>
                @endforeach
            </td>
            <td width="15" style="text-align: left">
                @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                    <p>{{ formatDate($booking->booking_date ?? '') }}</p>
                @endforeach
            </td>
            <td width="15" style="text-align: left">
                @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                    <p>{{ formatDateTime($booking->cancelled_date ?? '') }}</p>
                @endforeach
            </td>
            <td width="15" style="text-align: left">
                @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                    @foreach($booking->orders->unique('customer_location_id') as $order)
                        <p>{{ $order->customer->name ?? '' }}</p>
                    @endforeach
                @endforeach
            </td>
            <td width="15" style="text-align: left">
                @foreach($bookings->where('booking_date', $order->booking->booking_date) as $booking)
                    @foreach($booking->orders->unique('customer_location_id') as $order)
                        <p>{{ $order->location->location_code ?? 'N/A' }}</p>
                    @endforeach
                @endforeach
            </td>
            @foreach($products as $product)
                <td width="15">
                @php
                    $volumns = App\Model\Order::whereHas('booking', function($q) use($order, $product) {
                        $q->whereDate('booking_date', $order->booking->booking_date);
                    })
                    ->where('product_id', $product->id)->get();
                @endphp
                {{ $volumns->sum('amount') ?? 0 }}
                </td>
            @endforeach
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>