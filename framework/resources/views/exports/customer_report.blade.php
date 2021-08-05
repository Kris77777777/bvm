<table>
    <tr>
        <td colspan="5" align="center">Customer Report</td>
    </tr>
    <tr>
        <td>@lang('report.run_date')</td>
        <td colspan="3">{{ $run_date ?? '' }}</td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th width="15">@lang('report.customer_name')</th>
            <th width="15">@lang('report.phone_number')</th>
            <th width="15">@lang('report.customer_type')</th>
            <th width="15">@lang('report.wholesaler')</th>
            <th width="15">@lang('report.province')</th>
            <th width="15">@lang('report.number_of_station')</th>
            <th width="15">@lang('report.customer_credit_limit')</th>
            <th width="15">@lang('report.premise_type')</th>
            <th width="15">@lang('report.station_type')</th>
            @foreach($products as $product)
            <th width="15">@lang('report.total') <strong>{{ $product->name ?? '' }}</strong> @lang('report.delivery_amount')</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $customer)
        <tr>
            <td>{{$customer->name ?? ''}}</td>
            <td>{{$customer->phone_number ?? ''}}</td>
            <td>
                {{$customer->customer_type == 'individual_customer' ? 'Individual' : 'Entity'}}
            </td>
            <td>{{$customer->wholesaler_name ?? ''}}</td>
            <td>{{$customer->province->name ?? ''}}</td>
            <td>{{$customer->stations_count ?? 0}}</td>
            <td>$ {{$customer->credit_limit ?? ''}}</td>
            <td>{{$customer->premise_type->name ?? ''}}</td>
            <td>{{$customer->station_type->name ?? ''}}</td>
            @foreach($products as $product)
                <td>
                    {{ App\Model\Order::where('product_id', $product->id)->sum('amount') }}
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