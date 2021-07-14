@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item active">Notifications</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Notifications {!! request('type') ? '<label style="text-transform: capitalize; font-size: 14px">(' . str_replace("_", " ", request('type')) . ')</label>' : '' !!}</h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table">
                        <thead class="thead-inverse">
                        <tr>
                            <th></th>
                            <th>Title</th>
                            <th>Notification</th>
                            <th>Type</th>
                            <th width="90px">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @php   ($to = \Carbon\Carbon::now())
                            @forelse ($data as $index => $notification)
                                <tr>
                                    <td>{{ $data->firstItem() + $index }}</td>
                                    <td>{{ $notification->title_en }}</td>
                                    <td>{{ $notification->content_en }}</td>
                                    <td>
                                        {{ ucfirst($notification->type) }}
                                    </td>
                                    <td>
                                        <?php
                                            if(isset($url)) {

                                            } else {
                                                switch ($notification->type) {
                                                    case 'booking':
                                                        $url = "booking/{$notification->type_id}/edit";
                                                        break;
                                                    case 'delivery':
                                                        $url = "delivery/{$notification->type_id}/edit";
                                                        break;
                                                    case 'daily_inspection':
                                                        $url = "daily-inspection/{$notification->type_id}/edit";
                                                        break;
                                                    case 'vehicle_inspection':
                                                        $url = "vehicle-inspection/{$notification->type_id}/edit";
                                                        break;
                                                    case 'maintenance':
                                                        $url = "maintenance/{$notification->type_id}/edit";
                                                        break;
                                                    default:
                                                        $url = '#';
                                                        break;
                                                }
                                            }
                                        ?>
                                        <a href="{{ url($url) }}" class="btn btn-info"><i class="fa fa-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9999" class="text-center">No record</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <br>
                    @include('layouts.paginate')
                </div>
            </div>
        </div>
    </div>
@endsection