@extends('layouts.app')
@section('extra_css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/bootstrap-datetimepicker.min.css')}}">
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('menu.bookings')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.manage_bookings')</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <span class="pull-right">
                       <h4 style=" font-family:serif,Times New Roman, Times;"> ក្រុមហ៊ុន ប្រាយ​​ វិកថិរី មេគង្គ ភេត្រូលៀម អុីមផត-អិចផត ខូឡិលធីឌី</h4>
                         </span>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                         <span class="logo-lg">
                             <img src="{{ url('files/'. Hyvikk::get('icon_img') ) }}" class="navbar-brand" style="margin-top: -15px;height: 75px;">
                                 {{  Hyvikk::get('app_name')  }}
                         </span>
                            <span class="pull-right">
                                 <p>#46 Monivong Blvd Sangkat Sras Chork Khan Daun Penh Phnom Penh</p>
                                 <p>Tel: , Fax:(+855)23 992 093</p>
                                 <p>Email: info@bvmpetroleum.com</p>
                         </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3>ប័ណ្ណបញ្ជាទិញ&nbsp;</h3>
                            <h4>SALE ORDER VOUCHER</h4>
                        </div>​​​​​​​​
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('អតិថិជន(Customer)'), ['class' => 'form-label']) !!}
                                <select id="customer_id" name="customer_id" class="form-control customer-select2"
                                        v-select2 v-model="customer_id" @change='getLocation()' required>
                                    <option>Choose Customer</option>
                                    <option>Sok San</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>លេខកក់(Prepayment Ref.)</label>
                                <input type="text" class="form-control" placeholder="Enter payment Ref">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('ទូរស័ព្ទ (Phone)'), ['class' => 'form-label']) !!}
                                <input type="number" class="form-control" placeholder="Enter phone numbers">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>លេខបញ្ជាទិញ (S.O No.)</label>
                                <input type="number" class="form-control" placeholder="Enter S.O No">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('អុីម៉ែល (E-mail)'), ['class' => 'form-label']) !!}
                                <input type="email" class="form-control" placeholder="Enter email" id="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('date',__('កាលបរិច្ឆេទ (Date)'), ['class' => 'form-label']) !!}
                                <div class='input-group mb-3 date'>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                    </div>
                                    {!! Form::text('date',date("Y-m-d H:i:s"),['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('អាសយដ្ជាន (Address)'), ['class' => 'form-label']) !!}
                                <select id="customer_id" name="customer_id" class="form-control customer-select2"
                                        v-select2 v-model="customer_id" @change='getLocation()' required>
                                    <option>Choose address</option>
                                    <option>Phnom Penh</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('due_date',__('កាលបរិច្ឆេទផុតកំណត់ (Due Date)'), ['class' => 'form-label']) !!}
                                <div class='input-group mb-3 date'>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"> <span class="fa fa-calendar"></span></span>
                                    </div>
                                    {!! Form::text('due_date',date("Y-m-d H:i:s"),['class'=>'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('ទំនាក់ទំនង (Attn to)'), ['class' => 'form-label']) !!}
                                <select id="customer_id" name="customer_id" class="form-control customer-select2"
                                        v-select2 v-model="customer_id" @change='getLocation()' required>
                                    <option disabled>choose Attn to</option>
                                    <option>Phnom Penh</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>អ្នកស្នើរ (Requestor)</label>
                                <input type="text" class="form-control" placeholder="Requestor">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! Form::label('customer_id',__('ចំណាំ (Memo)'), ['class' => 'form-label']) !!}
                                <textarea class="form-control" rows="5" id="comment"></textarea>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th class="text-center">ល.រ<br>No</th>
                                <th class="text-center">លេខកូដទំនិញ<br>Item Code</th>
                                <th class="text-center">ឈ្មោះទំនិញ<br>Item Name</th>
                                <th class="text-center">បរិមាណ<br>QTY</th>
                                <th class="text-center">តម្លៃ<br>Unit Price</th>
                                <th class="text-center">សរុប<br>Amount</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-right">John</td>
                                <td class="text-right">Doe</td>
                                <td class="text-right">john@example.com</td>
                                <td class="text-right">Mary</td>
                                <td class="text-right">Moe</td>
                                <td class="text-right">mary@example.com</td>
                            </tr>
                            <tr>
                                <td colspan="3" style="border-bottom: hidden;border-left: hidden"></td>
                                <td colspan="2" class="text-right">សរុបតម្លៃ(Total Amount):</td>
                                <td class="text-right">11$</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-1"></div>
                        <div class="col-md-2" style="border: 1px solid black">
                            <p>កត់ត្រាដោយ (Recorded)</p><br>
                            <p>....../...../......</p>
                            <p>Name:</p>
                        </div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2" style="border: 1px solid black">
                            <p>កត់ត្រាដោយ (Recorded)</p><br>
                            <p>....../...../......</p>
                            <p>Name:</p>
                        </div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2" style="border: 1px solid black">
                            <p>កត់ត្រាដោយ (Recorded)</p><br>
                            <p>....../...../......</p>
                            <p>Name:</p>
                        </div>
                    </div>
                    <br>
                    <div class="row pull-right">
                        <a href="{{url('booking/print_booking/1')}}" title="@lang('fleet.print')"
                           style="margin-bottom: 5px;">
                            <button class="btn btn-success"><i class="fa fa-print"></i> @lang('fleet.print')</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section("script")
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{ asset('assets/js/datetimepicker.js') }}"></script>
    <script type="text/javascript">
        $('#due_date').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
        $('#date').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss', sideBySide: true, icons: {
                previous: 'fa fa-arrow-left',
                next: 'fa fa-arrow-right',
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down"
            }
        });
        $(".customer-select2").select2({
            placeholder: " Select Customer"
        });

        $(".product-select2").select2({
            placeholder: " Select Product",
        });

        $(".compartment-select2").select2({
            placeholder: " Select Compartment",
        });

        $(".location-select2").select2({
            placeholder: " Select Location",
        });

        $(document).on('focus', '.select2.select2-container', function (e) {
            // only open on original attempt - close focus event should not fire open
            if (e.originalEvent && $(this).find(".select2-selection--single").length > 0) {
                $(this).siblings('select').select2('open');
            }
        });
    </script>
@endsection