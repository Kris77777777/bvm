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

@section('content')
    <div class="row" id="createInspection" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Manage Schedule Inspection</h3>
                </div>
                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">
                        @include('vehicle-inspection.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('vehicle-inspection')}}">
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
        const groups = <?php echo json_encode($groups) ?>;
        const vehicles = <?php echo json_encode($vehicles) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/inspection/create.js')) }}"></script>
    <script type="text/javascript">
        $('#ins_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });
    </script>
    <script>

        $('.select2').select2()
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

