@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.customers')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active"> @lang('fleet.edit_customer')</li>
@endsection
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
    <style>
        .custom .nav-link.active {

            background-color:#3CB371 !important;
            color: inherit;
        }
    </style>
@endsection
@section('content')
    <div class="row" id="editCustomer" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.edit_customer')
                    </h3>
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
                    <form action="#" @submit.prevent="submit">
                        @include('customers.form')
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3" v-if="data.customer_type">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('customers')}}">
                                    <button type="button" class="btn btn-secondary">Back</button>
                                </a>
                            </div>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const categories = <?php echo json_encode($categories) ?>;
        const provinces = <?php echo json_encode($provinces) ?>;
        const districts = <?php echo json_encode($districts) ?>;
        const communes = <?php echo json_encode($communes) ?>;
        const villages = <?php echo json_encode($villages) ?>;
        const data = <?php echo json_encode($data) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/customer/edit.js')) }}"></script>
    <script type="text/javascript">
        $('#id_issued_date, #id_expiry_date, #contract_expriy_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });

        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
        $(".delete-btn").on('click', function () {
            var recordID = $(this).data('recordid');
            $("#myModal" + recordID).hide();
            var token = $(this).data('token');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/customers/location/' + recordID + '/delete',
                type: 'POST',
                data: {id: recordID},
                dataType: 'json',
            }).done(function () {
                location.reload();
            }).fail(function () {
                location.reload();
            });
        });

        $(".delete-btn_sub_customer").on('click', function () {
            var recordID = $(this).data('recordid');
            $("#sub_customer_Modal" + recordID).hide();
            var token = $(this).data('token');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{url("")}}' + '/customers/sub-customer/' + recordID + '/delete',
                type: 'POST',
                data: {id: recordID},
                dataType: 'json',
            }).done(function () {
                location.reload();
            }).fail(function () {
                location.reload();
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            $(".btn_detail button").click(async function () {
                await $(this).parent('.btn_detail').parent('.breakrow').nextUntil('.breakrow').slideToggle(200);
                if ($(this).parent('.btn_detail').hasClass('active')) {
                    $(this).html(`<i class='fa fa-plus'></i>`);
                } else {
                    $(this).html(`<i class='fa fa-minus'></i>`);
                }
                $(this).parent('.btn_detail').toggleClass('active');
            });
        });
        var openFileIDImage=function (event) {
            var input = event.target;
            var reader = new FileReader();
            reader.onload = function () {
                var dataURL = reader.result;
                var output = document.getElementById('show_id_image');
                output.src = dataURL;
            };
            reader.readAsDataURL(input.files[0]);
        }
    </script>
@endsection