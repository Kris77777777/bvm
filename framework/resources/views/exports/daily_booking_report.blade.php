<table>
    <tr>
        <td colspan="5" align="center">Daily Booking Report</td>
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
            <th>@lang('report.booking_date')</th>
            <th>@lang('report.truck')</th>
            <th>@lang('report.capacity')</th>
            <th>@lang('report.customer_name')</th>
            <th>@lang('report.customer_location_code')</th>
            <th>@lang('report.distance_km')</th>
            @foreach($products as $product)
                <th>{{ $product->name }}</th>
            @endforeach
            <th>@lang('report.move_to_delivery')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $booking)
        <tr>
            <td width="15">{{ formatDate($booking->booking_date ?? '') }}</td>
            <td width="15">{{ $booking->vehicle->model ?? 'N/A' }}</td>
            <td width="15">{{ $booking->orders->sum('amount') ?? 0 }}</td>
            <td width="15">
                @foreach($booking->orders->unique('customer_location_id') as $order)
                    <p>{{ $order->customer->name ?? '' }}</p>
                @endforeach
            </td>
            <td width="15">
                @foreach($booking->orders->unique('customer_location_id') as $order)
                    <p>{{ $order->location->location_code ?? 'N/A' }}</p>
                @endforeach
            </td>
            <td width="15">
            @php
                $distances = App\Model\Order::whereHas('booking', function($q) use($booking) {
                    $q->whereDate('booking_date', $booking->booking_date);
                })
                ->with('location')
                ->get()
                ->map(function($order) {
                    return $order->location->distance ?? 0;
                });
            @endphp
            {{$distances->unique()->sum()}}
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
            <td width="15">
                @php
                $delivery_ids = App\Model\Order::whereHas('booking', function($q) use($booking) {
                        $q->whereDate('booking_date', $booking->booking_date);
                    })->get()
                    ->map(function($order) {
                        return $order->delivery_id ? true : false;
                    })->toArray();
                @endphp
                {{(in_array(true, $delivery_ids)) ? 'Yes' : 'No'}}
            </td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>