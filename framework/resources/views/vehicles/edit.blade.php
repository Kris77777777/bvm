@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.edit') @lang('fleet.vehicle')</li>
@endsection
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
    <style>
        .custom .nav-link.active {

            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section('content')
    <div class="row" id="editVehicle" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.edit') @lang('fleet.vehicle')
                    </h3>
                </div>
                <div class="card-body">
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item">
                                <a class="nav-link active" href="#info-tab"
                                    data-toggle="tab"> @lang('fleet.general_info') 
                                    <i class="fa"></i>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="#compartment"
                                    data-toggle="tab"> @lang('fleet.compartment')  
                                    <i class="fa"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            <form action="#" @submit.prevent="submit">
                                @include('vehicles.form')
                                
                                <div class="row">
                                    <div class="col-md-12 mt-3 mb-3" v-if="data.vehicle_type">
                                        <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                        <a href="{{url('vehicles')}}">
                                            <button type="button" class="btn btn-secondary">Back</button>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="compartment" >
                            <a href="/vehicles/{{ $vehicle->id }}/compartment/create" 
                                class="btn btn-warning mt-3 mb-3">
                                    <i class="fa fa-plus"></i> @lang('fleet.addNew')
                            </a>

                            <table class="table">
                                <thead>
                                <tr>
                                    <th>@lang('fleet.no')</th>
                                    <th>@lang('fleet.compartment')</th>
                                    <th>@lang('fleet.capacity')</th>
                                    <th>@lang('fleet.booking_status')</th>
                                    <th>@lang('fleet.description')</th>
                                    <th>@lang('fleet.action')</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($compartments->compartments as $index => $compartment)
                                        <tr>
                                            <td>{{$index+1}}</td>
                                            <td>{{$compartment->name}}</td>
                                            <td>{{$compartment->amount}} Lite &nbsp</td>
                                            <td>{{$compartment->is_booked ? 'Booked' : 'Free'}}</td>
                                            <td>{{ $compartment->description }} </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-success dropdown-toggle"
                                                            data-toggle="dropdown">
                                                        <span class="fa fa-gear"></span>
                                                        <span class="sr-only">Toggle Dropdown</span>
                                                    </button>
                                                    <div class="dropdown-menu custom" role="menu">
                                                        <a class="dropdown-item"
                                                            href="{{ url('vehicles/'.$vehicle->id.'/compartment/'.$compartment->id.'/edit') }}"><span
                                                                    aria-hidden="true"
                                                                    class="fa fa-edit"
                                                                    style="color: #f0ad4e;"></span> @lang('fleet.edit')
                                                        </a>
                                                        <a class="dropdown-item" href="#" data-id="{{$compartment->id}}" data-toggle="modal"
                                                            data-target="#myModal{{$compartment->id}}"><span class="fa fa-trash" aria-hidden="true"
                                                                                        style="color: #dd4b39"></span> @lang('fleet.delete')
                                                        </a>
                                                    </div>
                                                </div>

                                                <div id="myModal{{$compartment->id}}" class="modal fade" role="dialog">
                                                    <div class="modal-dialog">
                                                        <!-- Modal content-->
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">@lang('fleet.delete')</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body" >
                                                                <p>@lang('fleet.confirm_delete')</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button id="delete_btn" class="btn btn-danger delete-btn" type="button" onclick="deleteCompartment({{$compartment->id}})" data-dismiss="modal">
                                                                    @lang('fleet.delete')
                                                                </button>
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('fleet.close')</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                        <tr>
                                            <td colspan="999">
                                                Total Capacity: <strong>{{ $vehicle->total_capactity ?? 0 }} Lite(s)</strong>
                                            </td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const data = <?php echo json_encode($vehicle) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/vehicle/edit.js')) }}"></script>
@endsection