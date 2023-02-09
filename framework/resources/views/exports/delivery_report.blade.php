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
            $all_products = [];
            $all_count_products = [];
            foreach ($data as $delivery) {
                $count_location = count($delivery->orders->unique('customer_location_id'));
                $all_locations[] = $count_location;
                $product_ids = $delivery->orders->pluck('product_id')->toArray();
                $all_products[] = array_count_values($product_ids);
                $all_product_ids = array_merge($all_product_ids, $product_ids);
            }
            $max_count_locations = count($all_locations) > 0 ? max($all_locations) : 1;
            $existed_orders = $products->whereIn('id', $all_product_ids);
            foreach ($existed_orders as $key => $product) {
                $count = [];
                foreach ($all_products as $value) {
                    if (array_key_exists($product->id, $value)) {
                        $count[] = $value[$product->id];
                    }
                }
                $all_count_products[] = count($count) > 0 ? max($count) : 1;
            }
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
            @foreach($existed_orders as $key => $product)
                @for ($i = 0; $i < $all_count_products[$key]; $i++)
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
        @if (count($data) > 0)
            @php
                $total_all = [];
                foreach ($existed_orders as $key => $product) {
                    for ($i = 0; $i < ($all_count_products[$key]); $i++) {
                        $total_all[$product->name][$i] = 0;
                    }
                    $total_all['Total_'.$product->name] = 0;
                }
                $total_all['Distance'] = 0;
                $total_all['Fuel_for_mission'] = 0;
                $total_all['Mission_allowance'] = 0;
                $total_all['Fuel_for_in_city'] = 0;
                $total_all['Fuel_for_pumping'] = 0;
                $total_all['Second_driver_mission_allowance'] = 0;
            @endphp
        @endif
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
                    <td style="font-family: 'hanuman'"><p>{{$order->customer->name.'-'.$order->location->name ?? 'N/A'}}</p></td>
                @endforeach
                @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                    @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                        <td style="font-family: 'hanuman'">N/A</td>
                    @endfor
                @endif
                @foreach($existed_orders as $key => $product)
                    @php
                        $total = 0;
                        $count = 0;
                        $i = 0;
                    @endphp
                    @foreach($delivery->orders as $order)
                        @php
                            if ($order->product_id == $product->id) {
                                $count += 1;
                                $total += $order->amount;
                                $total_all[$product->name][$i] += $order->amount;
                                $total_all['Total_'.$product->name] += $order->amount;
                                if ($i < count($delivery->orders)) {
                                    $i += 1;
                                }
                            }
                        @endphp
                        @if ($order->product_id == $product->id)
                            <td style="font-family: 'hanuman'">{{ number_format($order->amount, 2) }}</td>
                        @endif
                    @endforeach
                    @for ($i = 0; $i < ($all_count_products[$key] - $count); $i++)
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
                    $total_all['Distance'] += (($distance + $delivery->additional_km) * 2);
                    $total_all['Fuel_for_mission'] += $delivery->fuel_for_mission;
                    $total_all['Mission_allowance'] += ($delivery->mission_allowance + $delivery->additional_mission_allowance);
                    $total_all['Fuel_for_in_city'] += $delivery->fuel_for_in_city;
                    $total_all['Fuel_for_pumping'] += $delivery->fuel_for_pumping;
                    $total_all['Second_driver_mission_allowance'] += $delivery->second_driver_mission_allowance;
                @endphp
                <td style="font-family: 'hanuman'">{{ ($distance + $delivery->additional_km) * 2 ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_mission ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->mission_allowance + $delivery->additional_mission_allowance ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_in_city ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_pumping ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->second_driver_mission_allowance ?? '0' }}</td>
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
        @if (count($data) > 0)
            <tr>
                <td colspan="8"></td>
                @foreach ($existed_orders as $key => $product)
                    @for ($i = 0; $i < ($all_count_products[$key]); $i++)
                        <td style="font-family: 'hanuman'">{{ number_format($total_all[$product->name][$i], 2) }}</td>
                    @endfor
                    <td style="font-family: 'hanuman'">{{ number_format($total_all['Total_'.$product->name], 2) }}</td>
                @endforeach
                <td style="font-family: 'hanuman'">{{ $total_all['Distance'] }}</td>
                <td style="font-family: 'hanuman'">{{ $total_all['Fuel_for_mission'] }}</td>
                <td style="font-family: 'hanuman'">{{ $total_all['Mission_allowance'] }}</td>
                <td style="font-family: 'hanuman'">{{ $total_all['Fuel_for_in_city'] }}</td>
                <td style="font-family: 'hanuman'">{{ $total_all['Fuel_for_pumping'] }}</td>
                <td style="font-family: 'hanuman'">{{ $total_all['Second_driver_mission_allowance'] }}</td>
                <td colspan="5"></td>
            </tr>
        @endif
    </tbody>
</table>