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
            $existed_products = $products->whereIn('id', $all_product_ids);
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
            @foreach ($existed_products as $product)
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
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ការពិពណ៌នាកត់សម្គាល់</strong></th>
            <th width="20" style="font-family: 'hanuman'; background-color: #007B5F; color: white; font-size: 13px"><strong>ស្ថានភាព</strong></th>
        </tr>
    </thead>
    <tbody>
        @if (count($data) > 0)
            @php
                $total_all = [];
                foreach ($existed_products as $key => $product) {
                    $name = strtolower(str_replace(' ', '_', $product->name));
                    for ($i = 0; $i < $max_count_locations; $i++) {
                        $total_all[strtolower(str_replace(' ', '_', $name))][$i] = 0;
                    }
                    $total_all['total_'.$name] = 0;
                }
                $total_all['distance'] = 0;
                $total_all['fuel_for_mission'] = 0;
                $total_all['mission_allowance'] = 0;
                $total_all['fuel_for_in_city'] = 0;
                $total_all['fuel_for_pumping'] = 0;
                $total_all['second_driver_mission_allowance'] = 0;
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
                @foreach ($existed_products as $product)
                    @php
                        $total_amount = 0;
                        $order_ids = $delivery->orders->pluck('product_id')->toArray();
                        $name = strtolower(str_replace(' ', '_', $product->name));
                        $i = 0;
                    @endphp
                    @if (in_array($product->id, $order_ids))
                        @foreach($delivery->orders->unique('customer_location_id') as $uni_order)
                            @php
                                $sum_amount = 0;
                            @endphp
                            @foreach($delivery->orders->sortBy('customer_location_id') as $order)
                                @php
                                    $amount = 0;
                                    if ($order->product_id == $product->id && $order->customer_location_id == $uni_order->location->id) {
                                        $amount += $order->amount;
                                        $sum_amount += $amount;
                                        $total_amount += $amount;
                                    }
                                @endphp
                            @endforeach
                            <td style="font-family: 'hanuman'">{{ number_format($sum_amount,'2','.',',') }}</td>
                            @php
                                $total_all[$name][$i] += $sum_amount;
                                if ($i < count($delivery->orders->unique('customer_location_id'))) {
                                    $i += 1;
                                }
                            @endphp
                        @endforeach
                        @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                            @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                                <td style="font-family: 'hanuman'">0</td>
                            @endfor
                        @endif
                    @else
                        <td style="font-family: 'hanuman'">0.00</td>
                        <td style="font-family: 'hanuman'">0.00</td>
                    @endif
                    <td style="font-family: 'hanuman'">{{ number_format($total_amount,'2','.',',') }}</td>
                    @php
                        $total_all['total_'.$name] += $total_amount;
                    @endphp
                @endforeach
                @php
                    $distances = [];
                    foreach ($delivery->orders->unique('customer_location_id') as $order) {
                        $distances[] = $order->location->distance;
                    }
                    $distance = count($distances) > 0 ? max($distances) : 0;
                    $total_all['distance'] += (($distance + $delivery->additional_km) * 2);
                    $total_all['fuel_for_mission'] += $delivery->fuel_for_mission;
                    $total_all['mission_allowance'] += ($delivery->mission_allowance + $delivery->additional_mission_allowance);
                    $total_all['fuel_for_in_city'] += $delivery->fuel_for_in_city;
                    $total_all['fuel_for_pumping'] += $delivery->fuel_for_pumping;
                    $total_all['second_driver_mission_allowance'] += $delivery->second_driver_mission_allowance;
                @endphp
                <td style="font-family: 'hanuman'">{{ ($distance + $delivery->additional_km) * 2 ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_mission ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->mission_allowance + $delivery->additional_mission_allowance ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_in_city ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->fuel_for_pumping ?? '0' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->second_driver_mission_allowance ?? '0' }}</td>
                @foreach($delivery->orders->unique('customer_location_id') as $order)
                    <td style="font-family: 'hanuman'"><p>{{$order->location->station_contact_number ?? 'N/A'}}</p></td>
                @endforeach
                @if (count($delivery->orders->unique('customer_location_id')) < $max_count_locations)
                    @for ($i = 0; $i < ($max_count_locations - count($delivery->orders->unique('customer_location_id'))); $i++)
                        <td style="font-family: 'hanuman'">N/A</td>
                    @endfor
                @endif
                <td style="font-family: 'hanuman'">{{ $delivery->expect_complete_delivery_date != null ? formatDate($delivery->expect_complete_delivery_date) : 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->expect_return_date != null ? formatDate($delivery->expect_return_date) : 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->seal_number != null ? $delivery->seal_number : 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{ $delivery->description ?? 'N/A' }}</td>
                <td style="font-family: 'hanuman'">{{ str_replace('_', ' ', $delivery->status) }}
                </td>
            </tr>
        @empty
            <tr>
                <td style="font-family: 'hanuman'">No Record</td>
            </tr>
        @endforelse
        @if (count($data) > 0)
            <tr>
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white"></td>
                @for ($i = 0; $i < $max_count_locations; $i++)
                    <td style="font-family: 'hanuman'; background-color: #007B5F; color: white"></td>
                @endfor
                <td colspan="3" style="font-family: 'hanuman'; background-color: #007B5F; color: white"></td>
                @for ($i = 0; $i < $max_count_locations; $i++)
                    <td style="font-family: 'hanuman'; background-color: #007B5F; color: white"></td>
                @endfor
                @foreach ($existed_products as $key => $product)
                    @php
                        $name = strtolower(str_replace(' ', '_', $product->name));
                    @endphp
                    @for ($i = 0; $i < $max_count_locations; $i++)
                        <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ number_format($total_all[$name][$i],'2','.',',') }}</td>
                    @endfor
                    <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ number_format($total_all['total_'.$name],'2','.',',') }}</td>
                @endforeach
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ $total_all['distance'] }}</td>
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ $total_all['fuel_for_mission'] }}</td>
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ $total_all['mission_allowance'] }}</td>
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ $total_all['fuel_for_in_city'] }}</td>
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ $total_all['fuel_for_pumping'] }}</td>
                <td style="font-family: 'hanuman'; background-color: #007B5F; color: white">{{ $total_all['second_driver_mission_allowance'] }}</td>
                @for ($i = 0; $i < $max_count_locations; $i++)
                    <td style="font-family: 'hanuman'; background-color: #007B5F; color: white"></td>
                @endfor
                <td colspan="5" style="font-family: 'hanuman'; background-color: #007B5F; color: white"></td>
            </tr>
        @endif
    </tbody>
</table>