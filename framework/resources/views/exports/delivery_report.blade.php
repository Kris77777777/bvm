<table>
    <tr>
        <td colspan="5" align="center">Delivery Report</td>
    </tr>
    <tr>
        <td style="font-family: 'hanuman'">@lang('report.from_date')</td>
        <td colspan="3">{{ $from_date ?? '' }}</td>
    </tr>
    <tr>
        <td style="font-family: 'hanuman'">@lang('report.to_date')</td>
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
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>កាលបរិច្ឆេទដឹកជញ្ជូន (DD/MM/YY)</strong></th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ទីតាំងលេខកូដ {{ $i + 1 }}</strong></th>
            @endfor
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>រថយន្ត</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>អ្នកបើកបរ</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>អ្នកបើកបរ​ (អម)</strong></th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ឈ្មោះអតិថិជន ({{ $i + 1 }})</strong></th>
            @endfor
            @foreach($existed_orders as $product)
                @for ($i = 0; $i < $max_count_locations; $i++)
                    <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>{{ $product->name ?? '' }}</strong> ({{ $i + 1 }})</th>
                @endfor
                <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>{{ $product->name ?? '' }}</strong> (@lang('fleet.total'))</th>
            @endforeach
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ចម្ងាយផ្លូវទៅដល់គោលដៅសរុប (គម)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ចំណុះប្រេងរបប (លីត្រ)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>បេសកកម្ម (រៀល)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ថែមប្រេង ចូលក្រុង (លីត្រ)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ថែមបូម​(លីត្រ)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>បេសកកម្ម (រៀល)</strong></th>
            @for ($i = 0; $i < $max_count_locations; $i++)
                <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>លេខទូរស័ព្ទអតិថិជន ({{ $i + 1 }})</strong></th>
            @endfor
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>កាលបរិច្ឆេទគួរទៅដល់ (DD/MM/YY)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>កាលបរិច្ឆេទត្រឡប់មកវិញ (DD/MM/YY)</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ស្លាកសញ្ញាស្ថានីយ៍ដែលទម្លាក់ប្រេងជាក់ស្តែង</strong></th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $index => $delivery)
            <tr>
                <td style="font-family: 'hanuman'">{{ formatDate($delivery->delivery_date) ?? 'N/A' }}</td>
                @foreach($delivery->orders->unique('customer_location_id') as $order)
                    <td style="font-family: 'hanuman'"><p>{{$order->location->location_code ?? 'N/A'}}</p></td>
                @endforeach
                @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                    @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                        <td style="font-family: 'hanuman'">N/A</td>
                    @endfor
                @endif
                <td style="font-family: 'hanuman'">{{$delivery->vehicle->vehicle_model ?? 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{$delivery->driver->name ?? 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{$delivery->second_driver->name ?? 'N/A' }}</td>
                @foreach($delivery->orders->unique('customer_location_id') as $order)
                    <td style="font-family: 'hanuman'"><p>{{$order->customer->name ?? 'N/A'}}</p></td>
                @endforeach
                @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                    @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                        <td style="font-family: 'hanuman'">N/A</td>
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
                            <td style="font-family: 'hanuman'">{{ number_format($order->amount, 2) }}</td>
                        @endif
                    @endforeach
                    @for ($i = 0; $i < ($max_count_locations - $index); $i++)
                        <td style="font-family: 'hanuman'">0.00</td>
                    @endfor
                    <td style="font-family: 'hanuman'">{{ number_format($total, 2) }}</td>
                @endforeach
                @php
                    $distances = App\Model\Order::whereHas('booking', function($q) use($order) {
                        $q->whereDate('booking_date', $order->booking->booking_date);
                    })
                    ->with('location')
                    ->get()
                    ->map(function($order) {
                        return $order->location->distance ?? 0;
                    });
                    $distance = $distances->max();
                @endphp
                <td style="font-family: 'hanuman'">{{ ($distance + $delivery->additional_km) * 2 ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_mission ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->mission_allowance + $delivery->additional_mission_allowance ?? '0.00' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_in_city ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_pumping ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->second_driver_mission_allowance ?? '0.00' }}</td>
                @foreach($delivery->orders->unique('customer') as $order)
                    <td style="font-family: 'hanuman'"><p>{{$order->customer->phone_number ?? 'N/A'}}</p></td>
                @endforeach
                @if (count($delivery->orders->unique('customer')) < $max_count_locations)
                    @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer'))); $i++)
                        <td style="font-family: 'hanuman'">N/A</td>
                    @endfor
                @endif
                <td style="font-family: 'hanuman'">{{ $delivery->expect_complete_delivery_date != null ? formatDate($delivery->expect_complete_delivery_date) : 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->expect_return_date != null ? formatDate($delivery->expect_return_date) : 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->seal_number != null ? $delivery->seal_number : 'N/A' }}</td>
            </tr>
        @empty
            <tr>
                <td style="font-family: 'hanuman'">No Record</td>
            </tr>
        @endforelse
    </tbody>
</table>