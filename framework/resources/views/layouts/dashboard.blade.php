@extends('layouts.app')
@section('extra_css')
    <style>
        .custom .nav-link.active {

            background-color: #3CB371 !important;
            color: white;
        }
    </style>
@endsection
@section('content')
    @php($modules=unserialize(Auth::user()->getMeta('module')))
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.dashboard') Example</h3>
                </div>
                <div class="card-body">
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-pills custom">
                            <li class="nav-item"><a class="nav-link active" href="#ceo-tab"
                                                    data-toggle="tab">CEO<i
                                            class="fa"></i></a></li>
                            <li class="nav-item"><a class="nav-link" href="#option-tab"
                                                    data-toggle="tab">Option<i
                                            class="fa"></i></a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#sale-tab"
                                                    data-toggle="tab">Sale<i
                                            class="fa"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content col-md-12">
                        <div class="tab-pane active" id="ceo-tab">
                            <div class="row card-body">
                                <div class="col-md-12">
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                CEO
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-6">
                                                    <p style="text-align: center">Accumulate sale (MT) by Pro as
                                                        of...........</p>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|
ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="yearly" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                                <div class="chart col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <p class="pull-center" style="text-align: center">% OF MT BY
                                                                PRODUCT</p>
                                                            <div class="pull-right">
                                                                {{--                                                                {!! Form::select('year', $years, $year_select,['class'=>'form-control','style'=>'width:100px','id'=>'year']); !!}--}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|ri
m9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="test" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                CEO
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <p style="text-align: center">MT Actual Vs Plan</p>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|
ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="MT_Actual_Vs_Plan" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                CEO
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <p style="text-align: center">MT By Region aAs Of 28 March 2020</p>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|
ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="mt_by_region_aas_of" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="option-tab">
                            <div class="row card-body">
                                <div class="col-md-12">
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Truck
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-info"><i
                                                                                        class="fa fa-users"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck on Mission</span>
                                                                                <span class="info-box-number">12</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fa fa-cogs nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck Returning</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-secondary"><i
                                                                                        class="fa fa-id-card"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck Idle</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fa fa-road"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck under Repair & Maintenance</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck Inspected</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Repair & Maintenance
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-info"><i
                                                                                        class="fa fa-users"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Trucks Repairing Due in 7 days</span>
                                                                                <span class="info-box-number">12</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fa fa-cogs nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Repair Overdue</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-secondary"><i
                                                                                        class="fa fa-id-card"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Trucks Maintenance Due in 15 days</span>
                                                                                <span class="info-box-number">45</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fa fa-road"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Trucks Maintenance Overdue </span>
                                                                                <span class="info-box-number">67</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Calibration Due in 15 days</span>
                                                                                <span class="info-box-number">93</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Calibration Expired</span>
                                                                                <span class="info-box-number">30</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Road/Toll Tax Due in 15 days</span>
                                                                                <span class="info-box-number">53</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Road/Toll Tax Overdue</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-secondary"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck Insurance Policies Due in 15 days</span>
                                                                                <span class="info-box-number">56</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Truck Insurance Policies Expired</span>
                                                                                <span class="info-box-number">43</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-info"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Oil Delivery ID Due in 15 days</span>
                                                                                <span class="info-box-number">96</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fas fa-truck nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Oil Delivery ID Expired</span>
                                                                                <span class="info-box-number">93</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Driver
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-info"><i
                                                                                        class="fa fa-users"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Driver Assigned to Truck</span>
                                                                                <span class="info-box-number">82</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fa fa-cogs nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Driver Not Assigned to Truck</span>
                                                                                <span class="info-box-number">70</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-secondary"><i
                                                                                        class="fa fa-id-card"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Driver License Due in 15 Days</span>
                                                                                <span class="info-box-number">20</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fa fa-road"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Driver License Expired</span>
                                                                                <span class="info-box-number">53</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Route
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-info"><i
                                                                                        class="fa fa-users"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Route 1</span>
                                                                                <span class="info-box-number">12</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fa fa-cogs nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Route 2</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-secondary"><i
                                                                                        class="fa fa-id-card"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Route 3</span>
                                                                                <span class="info-box-number">27</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fa fa-road"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Route 4</span>
                                                                                <span class="info-box-number">50</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Delivery Confirmation
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-info"><i
                                                                                        class="fa fa-users"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Confirmed Delivery for today</span>
                                                                                <span class="info-box-number">12</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-success"><i
                                                                                        class="fa fa-cogs nav-icon"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Delivery Pending for todayRoute 2</span>
                                                                                <span class="info-box-number">23</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-secondary"><i
                                                                                        class="fa fa-id-card"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Confirmed Delivery for tomorrow</span>
                                                                                <span class="info-box-number">27</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fa fa-road"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Delivery Pending for tomorrow</span>
                                                                                <span class="info-box-number">50</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                                <div class="col-lg-4 col-xs-6">
                                                                    <a href="{{url('#')}}" style="color:black">
                                                                        <div class="info-box">
                                                                            <span class="info-box-icon bg-danger"><i
                                                                                        class="fa fa-road"></i></span>
                                                                            <div class="info-box-content">
                                                                                <span class="info-box-text">Booking Cancelled for today</span>
                                                                                <span class="info-box-number">50</span>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="sale-tab">
                            <div class="row card-body">
                                <div class="col-md-12">
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                Accumulate sale (MT) by Pro as
                                                of...........
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-6">
                                                    <p style="text-align: center">Accumulate sale (MT) by Pro as
                                                        of...........</p>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|
ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="accumulate_sale" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                                <div class="chart col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <p class="pull-center" style="text-align: center">% OF MT BY
                                                                PRODUCT</p>
                                                            <div class="pull-right">
                                                                {{--                                                                {!! Form::select('year', $years, $year_select,['class'=>'form-control','style'=>'width:100px','id'=>'year']); !!}--}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|ri
m9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="testing" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                MT Actual Vs Plan
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <p style="text-align: center">MT Actual Vs Plan</p>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|
ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="MT_Actual_Vs_Plan_test" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-success collapsed-card">
                                        <div class="card-header">
                                            <h3 class="card-title">
                                                MT By Region aAs Of 28 March 2020
                                                <span class="pull-right" style="cursor: pointer;"
                                                      data-widget="collapse" data-toggle="tooltip" title=""
                                                      data-original-title="Collapse">
                                                 <i class="fa fa-chevron-down"></i></span>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive" style="display: none;">
                                            <div class="row">
                                                <div class="chart col-md-12">
                                                    <p style="text-align: center">MT By Region aAs Of 28 March 2020</p>
                                                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])
                                                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|
ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))
                                                        @php($height="600")
                                                    @else
                                                        @php($height="300")
                                                    @endif
                                                    <div class="chart">
                                                        <canvas id="mt_by_region_aas_of_test" width="800"
                                                                height="{{ $height }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--        <div class="col-md-12">--}}
    {{--            <div class="card card-default">--}}
    {{--                <div class="card-header">--}}
    {{--                    <h3 class="card-title">@lang("fleet.monthly_chart") {{date("F")}}</h3>--}}
    {{--                </div>--}}
    {{--                <div class="card-body">--}}
    {{--                    <div class="row">--}}
    {{--                        <div class="col-md-6">--}}
    {{--                            <div class="card card-info">--}}
    {{--                                <div class="card-header"><h5> @lang('fleet.income') - @lang('fleet.expense') </h5></div>--}}
    {{--                                <div class="card-body">--}}
    {{--                                    <canvas id="canvas" width="400" height="400"></canvas>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                        <div class="col-md-6">--}}
    {{--                            <div class="card card-info">--}}
    {{--                                <div class="card-header"><h5> @lang('fleet.vehicle')  @lang('fleet.expenses') </h5>--}}
    {{--                                </div>--}}
    {{--                                <div class="card-body">--}}
    {{--                                    <canvas id="canvas2" width="400" height="400"></canvas>--}}
    {{--
</div>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
    {{--    <div class="row">--}}
    {{--        <div class="col-md-12">--}}
    {{--            <div class="card card-default">--}}
    {{--                <div class="card-header">--}}
    {{--                    <h3 class="card-title">@lang('fleet.yearly_chart')--}}

    {{--                        <div class="pull-right">--}}
    {{--                            {!! Form::select('year', $years, $year_select,['class'=>'form-control','style'=>'width:100px','id'=>'year']); !!}--}}
    {{--                        </div>--}}
    {{--                    </h3>--}}
    {{--                </div>--}}
    {{--                <div class="card-body">--}}
    {{--                    @php($useragent = $_SERVER['HTTP_USER_AGENT'])--}}
    {{--                    @if (preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4)))--}}
    {{--                        @php($height="600")--}}
    {{--                    @else--}}
    {{--                        @php($height="300")--}}
    {{--                    @endif--}}
    {{--                    <div class="chart">--}}
    {{--                        <canvas id="yearly" width="800" height="{{ $height }}"></canvas>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}


@endsection

@section("script2")
    <script src="{{ asset('assets/js/cdn/Chart.bundle.min.js')}}"></script>

    <script>
        window.chartColors = {
            red: 'rgb(255, 99, 132)',
            orange: 'rgb(255, 159, 64)',
            yellow: 'rgb(255, 205, 86)',
            green: 'rgb(75, 192, 192)',
            blue: 'rgb(54, 162, 235)',
            purple: 'rgb(153, 102, 255)',
            grey: 'rgb(201, 203, 207)',
            black: 'rgb(0,0,0)'
        };

        function random_color(i) {
            var color1, color2, color3;
            var col_arr = [];
            for (x = 0; x <= i; x++) {

                var c1 = [176, 255, 84, 220, 134, 66, 238];
                var c2 = [254, 61, 147, 114, 51, 26, 137];
                var c3 = [27, 111, 153, 93, 157, 216, 187, 44, 243];
                color1 = c1[Math.floor(Math.random())];
                color2 = c2[Math.floor(Math.random())];
                color3 = c3[Math.floor(Math.random())];

                col_arr.push("rgba(" + color1 + "," + color2 + "," + color3 + ",1)");
            }
            return col_arr;
        }

        var chartData = {
            labels: ["Radeth", "Philip", "Sokunthearith", "Sophiarun"],

            datasets: [{
                label: "EA92",
                backgroundColor: '#ff5462',
                borderColor: '#ff5462',
                data: ['8000', '6000', '4000'],
                fill: false,
            }, {
                label: "EA95",
                fill: false,
                backgroundColor: '#21bc6c',
                borderColor: '#21bc6c',
                data: ['3000', '2000', '7000'],
            }, {
                label: "DO",
                fill: false,
                backgroundColor: '#00FFFF',
                borderColor: '#21bc6c',
                data: ['1000', '5000', '5000'],
            }
            ]
        };

        var chartData1 = {
            labels: ["Region 1", "Region 2", "Region 3"],

            datasets: [{
                label: "EA92",
                backgroundColor: '#ff5462',
                borderColor: '#ff5462',
                data: ['8000', '6000', '4000', '7000'],
                fill: false,
            }, {
                label: "EA95",
                fill: false,
                backgroundColor: '#21bc6c',
                borderColor: '#21bc6c',
                data: ['3000', '2000', '7000'],
            }, {
                label: "DO",
                fill: false,
                backgroundColor: '#00FFFF',
                borderColor: '#21bc6c',
                data: ['1000', '5000', '5000'],
            }
            ]
        };
        var MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        var config = {
            type: 'bar',
            data: {
                labels: MONTHS,
                datasets: [{
                    label: "EA92",
                    backgroundColor: '#ff5462',
                    borderColor: '#ff5462',
                    data: ['100', '200' ,'222','300','400','444'],
                    fill: false,
                }, {
                    label: "EA95",
                    fill: false,
                    backgroundColor: '#21bc6c',
                    borderColor: '#21bc6c',
                    data: ['100', '200'],
                }, {
                    label: "DO",
                    fill: false,
                    backgroundColor: '#00FFFF',
                    borderColor: '#21bc6c',
                    data: ['100', '200'],
                }
                ]
            },
            options: {
                responsive: true,
                title: {
                    display: false,
                },
                tooltips: {
                    mode: 'index',
                    intersect: false,
                },
                hover: {
                    mode: 'nearest',
                    intersect: true
                },
                scales: {
                    xAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            {{--labelString: "@lang('fleet.month')"--}}
                        }
                    }],
                    yAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            {{--labelString: "@lang('fleet.amount')"--}}
                        }
                    }]
                }
            }
        };

        window.onload = function () {
            var ctx = document.getElementById("test").getContext("2d");
            window.myLine = new Chart(ctx,
                {
                    type: 'pie',
                    data: {
                        labels: ["EA92", "EA95", "DO"],
                        datasets: [{
                            backgroundColor: ['#00FFFF', '#21bc6c', '#ff5462'],
                            borderColor: 'white',
                            data: ['40', '20', '40'],
                            fill: false,
                        },
                        ]
                    },

                    options: {
                        responsive: true,

                        tooltips: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                });
            var ctx = document.getElementById("testing").getContext("2d");
            window.myLine = new Chart(ctx,
                {
                    type: 'pie',
                    data: {
                        labels: ["EA92", "EA95", "DO"],
                        datasets: [{
                            backgroundColor: ['#00FFFF', '#21bc6c', '#ff5462'],
                            borderColor: 'white',
                            data: ['40', '20', '40'],
                            fill: false,
                        },
                        ]
                    },

                    options: {
                        responsive: true,

                        tooltips: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                });
            var ctx = document.getElementById("yearly").getContext("2d");
            window.myLine = new Chart(ctx, config);
            var mt_by_region_aas_of = document.getElementById('mt_by_region_aas_of').getContext("2d");
            window.myMixedChart = new Chart(mt_by_region_aas_of, {
                type: 'bar',
                data: chartData1,
                options: {
                    legend: {display: false},
                    responsive: true,

                    tooltips: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });

            var mt_by_region_aas_of = document.getElementById('mt_by_region_aas_of_test').getContext("2d");
            window.myMixedChart = new Chart(mt_by_region_aas_of, {
                type: 'bar',
                data: chartData1,
                options: {
                    legend: {display: false},
                    responsive: true,

                    tooltips: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });

            var abc = document.getElementById("MT_Actual_Vs_Plan").getContext("2d");
            window.myMixedChart = new Chart(abc, {
                type: 'bar',
                data: chartData,
                options: {
                    legend: {display: false},
                    responsive: true,

                    tooltips: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });

            var abc = document.getElementById("MT_Actual_Vs_Plan_test").getContext("2d");
            window.myMixedChart = new Chart(abc, {
                type: 'bar',
                data: chartData,
                options: {
                    legend: {display: false},
                    responsive: true,

                    tooltips: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });

            var abc = document.getElementById("accumulate_sale").getContext("2d");
            window.myMixedChart = new Chart(abc, {
                type: 'bar',
                data: chartData,
                options: {
                    legend: {display: false},
                    responsive: true,

                    tooltips: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });

            {{--    var ctx = document.getElementById("canvas2").getContext("2d");--}}
            {{--    window.myMixedChart = new Chart(ctx, {--}}
            {{--        type: 'pie',--}}
            {{--        data: chartData3,--}}
            {{--        options: {--}}

            {{--            responsive: true,--}}
            {{--            title: {--}}
            {{--                display: false,--}}
            {{--                text: "@lang('fleet.chart')"--}}
            {{--            },--}}
            {{--            tooltips: {--}}
            {{--                mode: 'index',--}}
            {{--                intersect: true--}}
            {{--            }--}}
            {{--        }--}}
            {{--    });--}}
            {{--};--}}


            {{--var chartData3 = {--}}
            {{--    labels: [@foreach($expenses as $exp) "{{$vehicle_name[$exp->vehicle_id]}}", @endforeach],--}}
            {{--    datasets: [{--}}
            {{--        type: 'pie',--}}
            {{--        label: '',--}}
            {{--        backgroundColor: random_color({{count($expenses)}}),--}}
            {{--        borderColor: window.chartColors.black,--}}
            {{--        borderWidth: 1,--}}
            {{--        data: [@foreach($expenses as $exp) {{$exp->expense}}, @endforeach]--}}
            {{--    }]--}}
        };

    </script>
@endsection

@section('script')
    <script type="text/javascript">
        $("#year").on("change", function () {
            var year = this.value;
            // alert(status);
            window.location = "{{url('/')}}" + "?year=" + year; // redirect
        });
    </script>

    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ mix('dist/js/driver/create.js') }}"></script>
    <script>

    </script>
@endsection