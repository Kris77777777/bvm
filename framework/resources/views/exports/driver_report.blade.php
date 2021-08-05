<table>
    <tr>
        <td colspan="5" align="center">Driver Report</td>
    </tr>
    <tr>
        <td>@lang('report.run_date')</td>
        <td colspan="3">{{ $run_date ?? '' }}</td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th width="15">@lang('report.driver_name')</th>
            <th width="15">@lang('report.phone_number')</th>
            <th width="15">@lang('report.assigned_truck')</th>
            <th width="15">@lang('report.capacity')</th>
            <th width="15">@lang('report.employee_start_date')</th>
            <th width="15">@lang('report.employee_status')</th>
            <th width="15">@lang('report.license_expiry_date')</th>
            <th width="15">@lang('report.date_passed_due')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $driver)
        <tr>
        <td>{{$driver->name ?? ''}}</td>
            <td>{{$driver->phone_number ?? ''}}</td>
            <td align="left">{{$driver->vehicle->model ?? ''}}</td>
            <td>{{$driver->vehicle ? $driver->vehicle->compartments->sum('amount') : 0}}</td>
            <td>{{formatDate($driver->created_at) ?? ''}}</td>
            <td>
                @if($driver->status)
                    @lang('fleet.in_service')
                @else 
                    @lang('fleet.resigned')
                @endif
            </td>
            <td>{{ formatDate($driver->license_expiry_date) ?? null }}</td>
            <td align="center">
                @if(request('run_date'))
                    @if(Carbon\Carbon::parse(request('run_date'))->gt(Carbon\Carbon::parse($driver->license_expiry_date)))
                        {{ Carbon\Carbon::parse(request('run_date'))->diffInDays($driver->license_expiry_date) }}
                    @else
                        - {{ Carbon\Carbon::parse(request('run_date'))->diffInDays($driver->license_expiry_date) }}
                    @endif
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td>No Record</td>
        </tr>
    @endforelse
    </tbody>
</table>