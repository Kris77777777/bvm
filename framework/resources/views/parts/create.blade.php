@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("parts.index")}}">@lang('menu.manageParts')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.addParts')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.addParts')</h3>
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
                    {!! Form::open(['route' => 'parts.store','method'=>'post','files'=>true]) !!}
                    {!! Form::hidden("user_id",Auth::user()->id) !!}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('image', __('fleet.picture'), ['class' => 'form-label']) !!}
                                <br>
{{--                                {!! Form::file('image',null,['class' => 'form-control']) !!}--}}
                                <input type="file" class="form-control" name="image" accept=".png, .jpg, .jpeg">
                            </div>

                            <div class="form-group">
                                {!! Form::label('barcode', __('fleet.barcode'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('barcode', null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('title', __('fleet.title'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('title', null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('number', __('fleet.number'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('number', null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('description',__('fleet.description'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('description',null,['class'=>'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('status',__('fleet.status'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::select('status',["Active"=>"Active","Pending"=>"Pending", "Processing"=>"Processing", "Completed"=>"Completed","Hold"=>"Hold"],null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('availability', __('fleet.availability') , ['class' => 'form-label']) !!}
                                <b style="color: red">*</b><br>
                                <input type="radio" name="availability" class="flat-red gender" value="1"
                                       checked> @lang('fleet.available') &nbsp; &nbsp;

                                <input type="radio" name="availability" class="flat-red gender"
                                       value="0"> @lang('fleet.not_available')
                            </div>
                            <hr>
                            <div class="form-group">
                                {!! Form::label('udf1',__('fleet.add_udf'), ['class' => 'col-xs-5 control-label']) !!}
                                <div class="row">
                                    <div class="col-md-8">
                                        {!! Form::text('udf1', null,['class' => 'form-control']) !!}
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" class="btn btn-info add_udf"> @lang('fleet.add')</button>
                                    </div>
                                </div>
                            </div>
                            <div class="blank"></div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('vendor_id',__('fleet.vendor'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <select id="vendor_id" name="vendor_id" class="form-control" required>
                                    <option value="">-</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{$vendor->id}}">{{$vendor->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                {!! Form::label('category_id',__('fleet.parts_category'), ['class' => 'form-label']) !!}
                                <b style="color: red">*</b>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">-</option>
                                    @foreach($categories as $cat)
                                        <option value="{{$cat->id}}">{{$cat->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                {!! Form::label('manufacturer', __('fleet.manufacturer'), ['class' => 'form-label']) !!}
                                {!! Form::text('manufacturer', null,['class' => 'form-control']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('year', __('fleet.year1'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('year', null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('model', __('fleet.part_model'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::text('model', null,['class' => 'form-control','required']) !!}
                            </div>

                            <div class="form-group">
                                {!! Form::label('stock', __('fleet.qty_on_hand'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                {!! Form::number('stock', null,['class' => 'form-control','required']) !!}
                            </div>
                            <div class="form-group">
                                {!! Form::label('unit_cost', __('fleet.unit_cost'), ['class' => 'form-label']) !!}<b
                                        style="color: red">*</b>
                                <div class="input-group date">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{Hyvikk::get('currency')}}</span></div>

                                    {!! Form::number('unit_cost', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                            <div class="form-group">
                                {!! Form::label('note',__('fleet.note'), ['class' => 'form-label']) !!}
                                {!! Form::textarea('note',null,['class'=>'form-control','size'=>'30x2']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        {!! Form::submit(__('Save'), ['class' => 'btn btn-success']) !!}
                        <a href="{{route("parts.index")}}">
                            <button type="button" class="btn btn-secondary">Back</button>
                        </a>
                    </div>
                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        $("#vendor_id").select2({placeholder: "Select Vendor"});
        $("#category_id").select2({placeholder: "Select Part Category"});
        $("#status").select2({placeholder: "Select Status"})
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

        //Flat green color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
    </script>
@endsection