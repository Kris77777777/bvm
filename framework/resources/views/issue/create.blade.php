@extends('layouts.app')
@section('extra_css')
    <style type="text/css">
        .nav-tabs-custom > .nav-tabs > li.active {
            border-top-color: #00a65a !important;
        }

        /* The switch - the box around the slider */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        /* Hide default HTML checkbox */
        .switch input {
            display: none;
        }

        /* The slider */
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:focus + .slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked + .slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        .custom .nav-link.active {

            background-color: #21bc6c !important;

        }

    </style>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item "><a href="{{ url("/delivery")}}">Delivery</a></li>
    <li class="breadcrumb-item "><a href="{{ url("/delivery/$delivery_id/edit")}}">Edit Delivery</a>
    </li>
    <li class="breadcrumb-item active">New Issue</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.new_issue')</h3>

                </div>

                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    {!! Form::open(['route' => 'vehicles.store','files'=>true, 'method'=>'post','class'=>'form-horizontal','id'=>'accountForm']) !!}
                    {!! Form::hidden('user_id',Auth::user()->id) !!}
                    <div class="row card-body">
                        <div class="col-md-12">
                            <div class="form-group">
                                {!! Form::label('description', __('fleet.issue'), ['class' => 'form-label']) !!}
                                <textarea class="form-control" name="description"
                                          v-model="data.description" rows="5"
                                          style="resize: vertical"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="blank"></div>
                    <div style=" margin-bottom: 20px;">
                        <div class="form-group" style="margin-top: 15px;">
                            <div class="col-xs-6 col-xs-offset-3">
                                {!! Form::submit(__('fleet.submit'), ['class' => 'btn btn-success']) !!}
                                <a href="{{  url('/delivery/'.$delivery_id.'/edit') }}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>

            </div>
        </div>
    </div>


@endsection

@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <!-- bootstrap datepicker -->
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>

    <script type="text/javascript">

        $(".add_udf").click(function () {
            // alert($('#udf').val());
            var field = $('#udf1').val();
            if (field == "" || field == null) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please Enter Field Name!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'close',
                        },
                    }
                });
            } else {
                $(".blank").append('<div class="row"><div class="col-md-8">  <div class="form-group"> <label class="form-label">' + field.toUpperCase() + '</label> <input type="text" name="udf[' + field + ']" class="form-control" placeholder="Enter ' + field + '" required></div></div><div class="col-md-4"> <div class="form-group" style="margin-top: 30px"><button class="btn btn-danger" type="button" onclick="this.parentElement.parentElement.parentElement.remove();">Remove</button> </div></div></div>');
                $('#udf1').val("");
            }
        });

        $(document).ready(function () {
            $('#group_id').select2({placeholder: "Vehicle Group"});
            $('#type_id').select2({placeholder: "Select Vehicle Type"});
            $('#start_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#end_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#lic_exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#reg_exp_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });
            $('#issue_date').datepicker({
                todayHighlight: true,
                autoclose: true,
                format: 'yyyy-mm-dd'
            });

            //Flat green color scheme for iCheck
            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });

        });
    </script>
@endsection
