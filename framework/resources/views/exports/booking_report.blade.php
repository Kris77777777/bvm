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
            <th>@lang('fleet.vehicle')</th>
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
    @forelse($data as $index => $booking)
        <tr>
            <td class="15">{{ $booking->id ?? '' }}</td>
            <td class="15">{{ $booking->vehicle->vehicle_model ?? 'N/A' }}</td>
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
            @foreach($products as $product)
                <td width="15">
                @php
                    $volumns = App\Model\Order::whereHas('booking', function($q) use($booking, $product) {
                        $q->whereDate('booking_date', $booking->booking_date);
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