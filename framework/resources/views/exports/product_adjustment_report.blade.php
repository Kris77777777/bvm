<table>
    <tr>
        <td colspan="5" align="center">Product Adjustment Report</td>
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
            <th>@lang('report.product')</th>
            <th>@lang('report.begining_stock')</th>
            <th>@lang('report.stock_adjustment')</th>
            <th>@lang('report.adjustment_type')</th>
            <th>@lang('report.adjustment_note')</th>
            <th>@lang('report.stock_balance')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $adjustment)
        <tr>
            <td width="15">{{ $adjustment->product->name ?? '' }}</td>
            <td width="15">{{ $adjustment->physical_stock ?? 0 }}</td>
            <td width="15">{{$adjustment->qty ?? 0}}</td>
            <td width="15">{{$adjustment->stock_adjustment_type->name ?? ''}}</td>
            <td width="15">{{$adjustment->note ?? ''}}</td>
            <td width="15">{{($adjustment->qty + $adjustment->physical_stock) ?? 0}}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>