<table>
    <tr>
        <td colspan="5" align="center">Customer Contract Report</td>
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
            <th width="15">@lang('report.customer_credit_limit')</th>
            <th width="15">@lang('report.contract_expired_date')</th>
            <th width="15">@lang('report.date_passed_due')</th>
        </tr>
    </thead>
    <tbody>
    @forelse($data as $index => $customer)
        <tr>
            <td>{{$customer->name ?? ''}}</td>
            <td>{{$customer->phone_number ?? ''}}</td>
            <td>{{$customer->credit_limit ?? ''}}</td>
            <td>{{ formatDate($customer->contract_expriy_date) ?? '' }}</td>
            <td align="center">
                @if($run_date)
                    @if(Carbon\Carbon::parse($run_date)->gt(Carbon\Carbon::parse($customer->contract_expriy_date)))
                        {{ Carbon\Carbon::parse($run_date)->diffInDays($customer->contract_expriy_date) }}
                    @else
                        - {{ Carbon\Carbon::parse($run_date)->diffInDays($customer->contract_expriy_date) }}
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