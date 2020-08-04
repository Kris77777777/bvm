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
                            <th>Type</th>
                            <th>Notification</th>
                            <th>Info</th>
                            <th>Image</th>
                            <th>@lang('fleet.remaining_days')</th>
                            <th width="90px">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @php   ($to = \Carbon\Carbon::now())
                            @forelse ($notifications as $index => $notification)
                                <tr>
                                    <td>{{ $notifications->firstItem() + $index }}</td>
                                    <td>{{ $notification->title_en }}</td>
                                    <td>{{ $notification->content_en }}</td>
                                    @if($notification->type == 'service_reminder')
                                        @php($url = 'service-reminder')
                                        <td>
                                            @php ($data = \App\Model\ServiceReminderModel::with('vehicle')->find($notification->type_id))
                                            {{$data->vehicle->year}} {{$data->vehicle->make}} {{$data->vehicle->model}}
                                            <br>
                                            @lang('fleet.vin'):{{$data->vehicle->vin}}
                                            <br>
                                            @lang('fleet.plate'):{{$data->vehicle->license_plate}}
                                        </td>
                                        <td>
                                            @if($data->vehicle['vehicle_image'] != null)
                                                <img src="{{url('uploads/'.$data->vehicle['vehicle_image'])}}"
                                                     height="70px" width="70px">
                                            @else
                                                <img src="{{ asset("img/vehicle.jpeg")}}" height="70px"
                                                     width="70px">
                                            @endif
                                        </td>
                                    @elseif ($notification->type == 'renew_vehicle_insurance' || $notification->type == 'renew_vehicle_licence' || $notification->type == 'renew_vehicle_register')
                                        @php($url = 'vehicles/' . $notification->type_id . '/edit')
                                        <td>
                                            @php ($vehicle = \App\Model\VehicleModel::find($notification->type_id))
                                            {{$vehicle->year}} {{$vehicle->make}} {{$vehicle->model}}
                                            <br>
                                            @lang('fleet.vin'):{{$vehicle->vin}}
                                            <br>
                                            @lang('fleet.plate'):{{$vehicle->license_plate}}
                                        </td>
                                        <td>
                                            @if($vehicle->vehicle_image != null)
                                                <img src="{{url('uploads/'.$vehicle->vehicle_image)}}" height="70px"
                                                     width="70px">
                                            @else
                                                <img src="{{ asset("img/vehicle.jpeg")}}" height="70px"
                                                     width="70px">
                                            @endif
                                        </td>
                                    @elseif($notification->type == 'renew_driver_licence')
                                        @php($url = 'drivers/' . $notification->type_id . '/edit')
                                        <td>
                                            @php ($data = \App\Model\Driver::find($notification->type_id))
                                            {{$data->getMeta('first_name')}} {{$data->getMeta('last_name')}}
                                        </td>
                                        <td>
                                            @if($data->getMeta('profile_image') == null)
                                                <img src="{{ asset("img/no-user.jpg")}}" height="70px" width="70px">
                                            @else
                                                <img src="{{url('uploads/'.$data->getMeta('profile_image'))}}"
                                                     height="70px" width="70px">
                                            @endif
                                        </td>
                                    @else
                                        <td></td>
                                        <td></td>
                                    @endif
                                    <td>
                                        @if(in_array($notification->type, ['service_reminder', 'renew_vehicle_insurance', 'renew_vehicle_licence', 'renew_vehicle_register', 'renew_driver_licence']))
                                            @php($data = json_decode($notification->data))
                                            @php ($from = \Carbon\Carbon::createFromFormat('Y-m-d', $data->date))
                                            @php ($diff_in_days = $to->diffInDays($from))
                                            @if($diff_in_days >= 0)
                                                {{$diff_in_days}}
                                            @else
                                                <span class="text-danger">Expired</span>
                                            @endif
                                        @endif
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
                </div>
            </div>
        </div>
    </div>
@endsection