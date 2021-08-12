<table>
    <tr>
        <td colspan="5" align="center">Role Report</td>
    </tr>
    <tr>
        <td>@lang('report.role')</td>
        <td colspan="3">{{ App\Model\Role::where('id', request('role_id'))->first()->name ?? '' }}</td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th>@lang('report.user_name')</th>
            <th>@lang('report.email')</th>
            <th>@lang('report.role')</th>
            <th>@lang('report.description')</th>
            <th>@lang('report.is_active')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $user)
        <tr>
            <td width="15">{{$user->name ?? ''}}</td>
            <td width="15">{{$user->email ?? ''}}</td>
            <td width="15">
                {{ App\Model\Role::where('id', request('role_id'))->first()->name ?? '' }}
            </td>
            <td width="15">
                {{ App\Model\Role::where('id', request('role_id'))->first()->description ?? '' }}
            </td>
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

<table>
    <tr>
        <td colspan="5" align="center">Permissions</td>
    </tr>
</table>
<table>
    <tbody>
        @forelse($permissions as $key => $items)
            <tr>
                <td>{{ucfirst(str_replace('-', ' ', $key))}}<td>
                @foreach($items as $item)
                <td>{{ str_replace('-', ' ', $item->action->slug) }}</td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td>No Permission</td>
            </tr>
        @endforelse
    </tbody>
</table>
