@extends('layouts.app')

@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-briefcase float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.schedule_inspection')</h1>
    </div>
@endsection

@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('/vehicle-inspection') }}">Schedule Inspection</a></li>
    <li class="breadcrumb-item active">Add Schedule Inspection</li>
@endsection

@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Schedule Inspection</h3>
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
                    <p>The<b style="color:red;">*</b> field are required</p>
                    {!! Form::open(['url' => url('/vehicle-inspection'), 'method'=>'post', 'name' => 'form1']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Inspection Type <span style="color: red">*</span></label>
                                <select id="inspection_type" name="inspection_type" class="form-control" 
                                        style="width: 100%" required v-model="data.inspection_type">
                                        <option value="">Schedule Inspection</option>
                                        <option value="">Daily Inspection</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('ins_date',"Inspection Date", ['class' => 'form-label']) !!}
                                <b style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('ins_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Vehicle <span style="color: red">*</span></label>
                                <select id="customer_type" name="customer_type" class="form-control" 
                                        style="width: 100%" required v-model="data.customer_type">
                                    <option value="">-- Please Select --</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('vehicle_id',__('fleet.selectSchedule'), ['class' => 'form-label']) !!}<b style="color: red">*</b>
                                <select id="vehicle_id" name="vehicle_id" class="form-control select2-vehicle" required>
                                    <option value=""></option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{$vehicle->id}}"
                                        @if(old('vehicle_id') == $vehicle->id) selected @endif>{{$vehicle->license_plate}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label>Meter Reading (km)</label><b style="color: red">*</b>
                                <div class="input-group">
                                    {!! Form::number('meter_reading_outgoing', old('meter_reading_outgoing'),['class'=>'form-control', 'required']) !!}
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Note</label>
                                <div class="input-group">
                                    {!! Form::textarea('note',null,['class'=>'form-control', 'rows' => 5, 'style' => 'resize: vertical;']) !!}
                                </div>
                            </div>
                        </div>

                        @foreach($groups as $index => $group)
                            <div class="col-md-12">
                                <b>{{ $group->name }}</b>
                                &nbsp; &nbsp; &nbsp;<input type="radio" class="flat-red selectAll" name="group[{{$group->id}}]" onchange="selectAll({{$group->id}}, 1);" value="1" > All Yes
                                &nbsp; &nbsp; &nbsp;<input type="radio" class="flat-red selectAll" name="group[{{$group->id}}]" onchange="selectAll({{$group->id}}, 0);" value="0" > All No
                                <hr>
                            </div>
                            @foreach($group->questions as $question)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <p>{{ $question->name }}</p>
                                    <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red question_radio" data-group="{{$group->id}}" value="1" @if(old("question_ids." . $question->id) === "1") checked @endif> Yes &nbsp; &nbsp; &nbsp;
                                    <input type="radio" name="question_ids[{{$question->id}}]" class="flat-red question_radio" data-group="{{$group->id}}" value="0" @if(old("question_ids." . $question->id) === "0") checked @endif> No &nbsp; &nbsp; &nbsp;
                                    <input type="text" name="question_notes[{{$question->id}}]" value="{{old("question_notes." . $question->id)}}" style="width: 300px; margin-top:5px;">
                                </div>
                            </div>
                            @endforeach
                        @endforeach
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            {!! Form::submit('Add Schedule Inspection', ['class' => 'btn btn-success']) !!}&nbsp
                            <a href="{{ url('/vehicle-inspection') }}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script type="text/javascript">
        $('#ins_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });
    </script>
    <script>
        $('.selectAll').on('ifChanged', function (event) {
             $(event.target).trigger('change'); 
        });

        function selectAll(group_id, val) {
            // $('input[data-group="'+group_id+'"][value="'+val+'"].question_radio').prop('checked', true);
            $('input[data-group="'+group_id+'"][value="'+val+'"].question_radio').iCheck('check', true);
        }

        $(document).ready(function () {

            $(".select2-vehicle").select2({placeholder: 'Select Vehicle'});

            $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                checkboxClass: 'icheckbox_flat-green',
                radioClass: 'iradio_flat-green'
            });
        });
        <?php if(session()->has('warning')): ?>
        $.confirm({
            title: 'Message!',
            content: 'Please select at least one  ' +
                'ផ្នែកខាងក្នុងការប៊ីន ឬ​ ផ្នែកម៉ាស៊ីនរថយន្ត ឬក៏ ផ្នែកខាងក្រោមរថយន្ត!',
            type: 'orange',
            typeAnimated: true,
            buttons: {
                close: {
                    text: 'close',
                },
            }
        });
        <?php (session()->forget('warning')); ?>
        <?php endif; ?>
    </script>
@endsection

