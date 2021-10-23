<table>
    <tr>
        <td colspan="5" align="center">Trip Issue Report</td>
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
            <th>@lang('report.date')</th>
            <th>@lang('report.time')</th>
            <th>@lang('report.driver')</th>
            <th>@lang('report.issue_name')</th>
            <th>@lang('report.delivery_id')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $trip_issue)
        <tr>
            <td width="15">{{ formatDate($trip_issue->created_at ?? '') }}</td>
            <td width="15">{{ formatDate($trip_issue->created_at ?? '') }}</td>
            <td width="15">{{ $trip_issue->driver->name ?? '' }}</td>
            <td width="15">{{ $trip_issue->trip_issue->name ?? '' }}</td>
            <td width="15">{{ $trip_issue->from_id ?? '' }}</td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>