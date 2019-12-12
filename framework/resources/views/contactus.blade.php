@extends("layouts.app")
@section("breadcrumb")
<li class="breadcrumb-item active">@lang('fleet.contact')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">
                  @lang('fleet.contact')
                  </h3>

                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table">
  <thead class="thead-inverse">
    <tr>
      <th>@lang('fleet.user')</th>
      <th>@lang('fleet.message')</th>
    </tr>
  </thead>
  <tbody>
  @foreach($messages as $msg)
  <tr>
    <td>{{$msg->user->name}}</td>
    <td>{{$msg->message}}</td>
  </tr>
  @endforeach
  </tbody>
  </table>

                </div>
            </div>
        </div>
    </div>

@endsection

