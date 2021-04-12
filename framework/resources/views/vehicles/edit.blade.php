@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.vehicles')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("vehicles.index")}}">@lang('fleet.vehicles')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.edit_vehicle')</li>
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
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.edit_vehicle')
                    </h3>
                </div>
                <div class="card-body">
                    @if (count($errors) > 0)
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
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
                        <div class="tab-pane active" id="info-tab" v-cloak>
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
                        <div class="tab-pane" id="compartment" v-cloak>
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
    <script src="{{ url('framework/public'.mix('dist/js/vehicle/compartment.js')) }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#group_id').select2({placeholder: "Vehicle Group"});
            $('#type_id').select2({placeholder: "Select Vehicle Type"});
            $('#engine_type').select2({placeholder: "Select Engine Type"});
            @if(isset($_GET['tab']) && $_GET['tab']!="")
            $('.nav-pills a[href="#{{$_GET['tab']}}"]').tab('show')
            @endif
            $('#driver_id').select2({
               placeholder:'Select Driver'
            });
            $('#start_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#end_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#lic_exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#reg_exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $('#issue_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'dd-mm-yyyy'
            });
            $(document).on("click", ".del_info", function (e) {
                var hvk = confirm("Are you sure?");
                if (hvk == true) {
                    var vid = $(this).data("vehicle");
                    var key = $(this).data('key');
                    var action = "{{ route('acquisition.index')}}/" + vid;
                    $.ajax({
                        type: "POST",
                        url: action,
                        data: "_method=DELETE&_token=" + window.Laravel.csrfToken + "&key=" + key + "&vehicle_id=" + vid,
                        success: function (data) {
                            $("#acq_table").empty();
                            $("#acq_table").html(data);
                            new PNotify({
                                title: 'Deleted!',
                                text: '@lang("fleet.deleted")',
                                type: 'wanring'
                            })
                        }
                        ,
                        dataType: "HTML",
                    });
                }
            });
            $("#add_form").on("submit", function (e) {
                $.ajax({
                    type: "POST",
                    url: $(this).attr("action"),
                    data: $(this).serialize(),
                    success: function (data) {
                        $("#acq_table").empty();
                        $("#acq_table").html(data);
                        new PNotify({
                            title: 'Success!',
                            text: '@lang("fleet.exp_add")',
                            type: 'success'
                        });
                    },
                    dataType: "HTML"
                });
                e.preventDefault();
            });
            $("#accountForm").on("submit", function (e) {

                $.ajax({
                    type: "POST",
                    url: $("#accountForm").attr("action"),
                    data: new FormData(this),
                    mimeType: 'multipart/form-data',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: new PNotify({
                        title: 'Success!',
                        text: '@lang("fleet.ins_add")',
                        type: 'success'
                    }),
                    dataType: "json",
                });
                e.preventDefault();
            });
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

        });

        function deleteCompartment(id)
        {
            $.ajax({
                headers:{
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}'+'/vehicle/compartment/'+ id + '/delete',
                type: 'POST',
                data: {id : id},
                dataType: 'json',

            }).done(function() {
                location.reload();
            }).fail(function() {
                location.reload();
            });
        }

        var openFileVehicleImage=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_vehicle_image');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }

        $(document).ready(function () {

            $('#pump_build_in_1').click(function () {
                $('#pump_consumtion').html("Pump Consumption (DO)");
            });

            $('#pump_build_in_0').click(function () {

                $('#pump_consumtion').html("Pump Consumption  (EA 92)")
            });


            $('#submitButton').click(function () {
                $(':required:invalid', '#vehicle_form').each(function () {
                    var id = $('.tab-pane').find(':required:invalid').closest('.tab-pane').attr('id');

                    $('a[href="#' + id + '"]').tab('show');
                });
            });
        });
    </script>
@endsection