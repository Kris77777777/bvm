@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item"><a href="/vehicles/{{ request()->segment(2) }}/edit"> @lang('fleet.edit') @lang('fleet.vehicle')</a></li>
    <li class="breadcrumb-item"><a href="/vehicles/{{ request()->segment(2) }}/edit#compartment"> @lang('fleet.compartment')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.edit') @lang('fleet.compartment')</li>
    
@endsection
@section('content')
    <div class="row" id="editCompartment" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                    @lang('fleet.edit') @lang('fleet.compartment')
                    </h3>
                </div>
                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('vehicles.compartment_form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" id="btn-save" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('vehicles')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const data = <?php echo json_encode($compartment) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/vehicle/edit_compartment.js')) }}"></script>
@endsection