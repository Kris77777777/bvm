<table class="table" id="ajax_table">
  <thead class="thead-inverse">
    <tr>

      <th>@lang('fleet.make')</th>
      <th>@lang('fleet.model')</th>
      <th>@lang('fleet.code')</th>
      <th>@lang('fleet.licensePlate')</th>
      <th>@lang('fleet.incomeType')</th>
      <th>@lang('fleet.date')</th>
      <th>@lang('fleet.amount')</th>
      <th>@lang('fleet.mileage') (km)</th>
      <th>@lang('fleet.delete')</th>
    </tr>
  </thead>
  <tbody>
  @foreach($today as $row)
     <tr>

      <td>{{$row->vehicle->make}}</td>

      <td>{{$row->vehicle->model}}</td>
      <td>{{$row->vehicle->code}}</td>
      <td>{{$row->vehicle->license_plate}}</td>
      <td>{{$row->category->name}}</td>
      <td>{{$row->date}}</td>
      <td>{{Hyvikk::get('currency')}} {{$row->amount}}</td>
      <td>{{$row->mileage}}</td>
      <td>
        {!! Form::open(['url' => 'income/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]) !!}

          {!! Form::hidden("id",$row->id) !!}

        <button type="button" class="btn btn-danger delete" data-id="{{$row->id}}" title="@lang('fleet.delete')"><span class="fa fa-times" aria-hidden="true"></span></button>


        {!! Form::close() !!}
      </td>
    </tr>
  @endforeach

  </tbody>
  </table>


<script type="text/javascript">
  $("#total_today").empty();
  $("#total_today").html({{ $total }});
  $('#ajax_table').DataTable({
    "language": {
        "url": '{{ __("fleet.datatable_lang") }}',
     }
  });
</script>