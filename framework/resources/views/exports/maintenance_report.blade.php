<table>
    <tr>
        <td colspan="5" align="center">Maintenance Report</td>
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
            <th>@lang('report.repair_issue')</th>
            <th>@lang('report.description')</th>
            <th>@lang('report.expense')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $maintenance)
        <tr>
            <td width="15">{{ $maintenance->vehicle->model ?? '' }}</td>
            <td width="15">{{ $maintenance->vehicle ? $maintenance->vehicle->compartments->sum('amount') : 0 }}</td>
            <td width="15">{{ $maintenance->repair_issue->title ?? 0 }}</td>
            <td width="15">{{ $maintenance->repair_issue->description ?? '' }}</td>
            <td width="15">$ {{ currency($maintenance->maintenance_vendors->sum('total_amount')) ?? 0}}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>