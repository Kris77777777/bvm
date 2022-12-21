<table class="table" id="ajax_table">
  <thead class="thead-inverse">
    <tr>

      <th>@lang('fleet.make')</th>
      <th>@lang('fleet.model')</th>
      <th>@lang('fleet.code')</th>
      <th>@lang('fleet.licensePlate')</th>
      <th>@lang('fleet.expenseType')</th>
      <th>@lang('fleet.vendor')</th>
      <th>@lang('fleet.date')</th>
      <th>@lang('fleet.amount')</th>
      <th>@lang('fleet.note')</th>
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
      <td>
        @if($row->type == "s")
        {{$row->service->description}}
        @else
        {{$row->category->name}}
        @endif
      </td>
      <td>
        @if($row->vendor_id != null)
          {{$row->vendor->name}}
        @endif
      </td>
      <td>{{$row->date}}</td>
      <td>{{Hyvikk::get('currency')}} {{$row->amount}}</td>
      <td>{{$row->comment}}</td>
      <td>
        {!! Form::open(['url' => 'expense/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal del_form','id'=>'form_'.$row->id]) !!}

          {!! Form::hidden("id",$row->id) !!}

        <button type="button" class="btn btn-danger delete" id="btn_delete" data-id="{{$row->id}}" title="@lang('fleet.delete')">
          <span class="fa fa-times" aria-hidden="true"></span></button>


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