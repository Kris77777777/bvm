<table>
    <tr>
        <td colspan="5" align="center">User Report</td>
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
            <th>@lang('report.first_name')</th>
            <th>@lang('report.last_name')</th>
            <th>@lang('report.email')</th>
            <th>@lang('report.role')</th>
            <th>@lang('report.report_to')</th>
            <th>@lang('report.created_at')</th>
            <th>@lang('report.is_active')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $user)
        <tr>
            <td width="15">{{$user->first_name ?? ''}}</td>
            <td width="15">{{$user->last_name ?? ''}}</td>
            <td width="15">{{$user->email ?? ''}}</td>
            <td width="15">
                @foreach($user->roles as $role)
                    {{ $role->name }}, 
                @endforeach
            </td>
            <td width="15">
                @foreach($user->roles as $role)
                    {{ $role->name }}, 
                @endforeach
            </td>
            <td width="15">{{formatDate($user->created_at) ?? ''}}</td>
            <td width="15">
                @if($user->status == 'approved')
                    Yes
                @else 
                    No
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