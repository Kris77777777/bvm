@extends('layouts.app')
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ url('station')}}">Station</a></li>
    <li class="breadcrumb-item active">Edit Station</li>
@endsection
@section('content')
    <div class="row" id="EditStation">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Edit Station</h3>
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
                    <div class="tab-content">
                        <div class="tab-pane active" id="info-tab">
                            <p>The<b style="color:red;">*</b> field are required</p>
                            <form action="#" method="post" @submit.prevent="submit">
                                {{ csrf_field() }}
                                <div class="row card-body">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Code</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="code" v-model="code" :value="code" required class="form-control" placeholder="enter station code">
                                                <input type="hidden" name="id" v-model="id" :value="id">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Station Name</label><b style="color: red">*</b>
                                            <div class="col-xs-6">
                                                <input type="text" name="name" v-model="name" :value="name" class="form-control" placeholder="enter station name" required >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-5 control-label">Maximum Storage capacity (L)</label><b style="color: red">*</b>
                                            <input type="number" id="maximum_storage_capacity" v-model="maximum_storage_capacity" class="form-control" name="maximum_storage_capacity"  :value="maximum_storage_capacity" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Station Type</label>
                                            <select v-select2 multiple :data-id="id" name="station_type_id" v-model="station_type_id" class="form-control select2-station_type">
                                                @foreach($station_types as $station_type)
                                                <option value="{{$station_type->id}}">{{$station_type->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" @onclick="updateStation()" class="btn btn-success">Save</button>
                                        <a href="{{url('station')}}"><button type="button" class="btn btn-secondary">Back</button></a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const url = '{{url('')}}';
        const station_types = <?php echo json_encode($station_types) ?>;
        const station = <?php echo json_encode($station) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/station/edit.js')) }}"></script>
    <script>
        $(".select2-station_type")
            .select2({placeholder: 'Select Maintenance Types'})
            .on('select2:unselect', function (e) {
                maintenance_vue.removeMaintenanceType($(this).data('id'), e.params.data.id);
            });
    </script>
@endsection