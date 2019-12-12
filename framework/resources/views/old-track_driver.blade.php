@extends("layouts.app")
@section("breadcrumb")
<li class="breadcrumb-item active">@lang('fleet.maps')</li>
@endsection
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header">
              <h3 class="card-title">
              @lang('fleet.maps')
              </h3>
            </div>

            <div class="card-body">
              <div class="row">
            	<div style="width: 100%; height: 400px;" id="map_canvas"></div>
                <input type="hidden" name="lat" id="lat" value="">
                <input type="hidden" name="long" id="long" value="">
              </div>
              <div class="row">
                <div style="width: 100%; height: 400px;" id="map-canvas"></div>
              </div>
              <div class="row table-responsive" style="margin-top: 10px;">
                <table class="table display" id="data_table">
                  <thead class="thead-inverse">
                    <tr>
                      <th>@lang('fleet.driver')</th>
                      <th>@lang('fleet.status')</th>
                      <th>@lang('fleet.track')</th>
                    </tr>
                  </thead>
                  <tbody id="details">
                    @foreach($details as $d)
                    <tr>
                      <td>{{$d["user_name"]}}</td>
                      <td>
                        @if($d['availability'] == "1")
                          <span class="text-success">@lang('fleet.online')</span>
                        @else
                          <span class="text-danger">@lang('fleet.offline')</span>
                        @endif
                      </td>
                      <td>
                        <a class="btn btn-info" href="{{url('track-driver/'.$d['user_id'])}}">@lang('fleet.track')</a>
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

@endsection
@section('script')

<script src="https://maps.googleapis.com/maps/api/js?key={{Hyvikk::api('api_key')}}"></script>

<script>
  function gm_authFailure() {
    new PNotify({
      title: 'Error!',
      text: 'Invalid API key.<br> Please check your API key and try again!',
      type: 'error',
      delay: 20000
    });
  };
  initialize();

  function initialize() {

      var myLatLng = new google.maps.LatLng( "{{$driver['position']['lat']}}", "{{$driver['position']['long']}}" ),
          myOptions = {
              zoom: 5,
              center: myLatLng,
              mapTypeId: google.maps.MapTypeId.ROADMAP
              },
          map = new google.maps.Map( document.getElementById( 'map-canvas' ), myOptions ),
          marker = new google.maps.Marker( { position: myLatLng, map: map} );


      marker.setMap( map );

      // moveBus( map, marker );
      getMarkers(map, marker);
  }


  function getMarkers(map, marker) {
    setTimeout(function(){
      // getMarkers();
    $.get('{{url("/markers")}}', {}, function(res,resp) {
      // console.dir(res);

      $('#details').empty();
      for(var i=0, len=res.length; i<len; i++) {
        var active_status = res[i].status;
        if(active_status == 'Online'){
          var color = "text-success";
        }
        else{
          var color = "text-danger";
        }
        var d_id = res[i].id;
        // alert(d_id);
        $('#details').append("<tr><td>"+res[i].name+"</td><td><span class='"+color+"'>"+active_status+"</span></td><td><a class='btn btn-info' href={{url('track-driver/')}}/"+d_id+">@lang('fleet.track')</a></td></tr>");
      }
    }, "json");

    $.get('{{url("/markers")}}', {}, function(res,resp) {
      // console.dir(res);
      marker.setPosition( new google.maps.LatLng( 12.3850, 77.4867 ) );

    }, "json");
    // window.setTimeout(getMarkers(map,marker),5000);
    },5000);
  }


  // function moveBus( map, marker ) {
  //     setTimeout(function() {
  //         marker.setPosition( new google.maps.LatLng( 12.3850, 77.4867 ) );

  //     }, 2000);
  // };
</script>
<script type="text/javascript">
function gm_authFailure() {
    new PNotify({
      title: 'Error!',
      text: 'Invalid API key.<br> Please check your API key and try again!',
      type: 'error',
      delay: 20000
    });
  };

  $(document).ready(function() {
    setTimeout(function(){

         //Time between marker refreshes
        var INTERVAL = 5000;

        //Used to remember markers
        var markerStore = {};

        // var myLatlng = new google.maps.LatLng(30.2353412,-92.010498);

        var myLatlng = new google.maps.LatLng("{{$driver['position']['lat']}}", "{{$driver['position']['long']}}");
          var myOptions = {
              zoom: 13,
              center: myLatlng,
              mapTypeId: google.maps.MapTypeId.ROADMAP,
          }
          var map = new google.maps.Map(document.getElementById("map_canvas"), myOptions);

          var infowindow = new google.maps.InfoWindow();
          var marker = new google.maps.Marker({
                  position: new google.maps.LatLng("{{$driver['position']['lat']}}", "{{$driver['position']['long']}}"),
                  title:"{{$driver['name']. ' ('.$driver['status'].')'}}",
                  map:map,
                  // draggable: true,
                  icon:'{{url("/")}}/{{$driver["icon"]}}'
                });

                google.maps.event.addListener(marker, 'click', (function(marker) {
                  return function() {
                    infowindow.setContent("{{$driver['name']}}");
                    infowindow.open(map, marker);

                  }
                }));

        getMarkers();


        function getMarkers() {
          // console.log('getMarkers');
          $.get('{{url("/markers")}}', {}, function(res,resp) {
            // console.dir(res);

            $('#details').empty();
            for(var i=0, len=res.length; i<len; i++) {
              var active_status = res[i].status;
              if(active_status == 'Online'){
                var color = "text-success";
              }
              else{
                var color = "text-danger";
              }
              var d_id = res[i].id;
              // alert(d_id);
              $('#details').append("<tr><td>"+res[i].name+"</td><td><span class='"+color+"'>"+active_status+"</span></td><td><a class='btn btn-info' href={{url('track-driver/')}}/"+d_id+">@lang('fleet.track')</a></td></tr>");
            }
          }, "json");
  // alert("{{$driver['id']}}");
$.get('{{url("/single-driver")."/".$driver["id"]}}', {}, function(res,resp) {

        marker.setPosition( new google.maps.LatLng(res.position.lat,res.position.long) );




                }, "json");
            window.setTimeout(getMarkers,INTERVAL);
        }

    },2000);

})
</script>

@endsection