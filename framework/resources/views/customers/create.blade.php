@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-address-card float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.customers')</h1>
    </div>
@endsection
@section("breadcrumb")
    <li class="breadcrumb-item"><a href="{{ route("customers.index")}}">@lang('fleet.customers')</a></li>
    <li class="breadcrumb-item active">@lang('fleet.add_new')</li>
@endsection
@section('extra_css')
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-datepicker.min.css')}}">
@endsection
@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js"></script>
    <div class="row" id="createCustomer">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('fleet.add_new')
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
                    {!! Form::open(['route' => 'customers.store','files'=>true,'method'=>'post']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Customer Type <span style="color: red">*</span></label>
                                <select id="customer_type" name="customer_type" class="form-control" 
                                        style="width: 100%" required v-model="data.customer_type">
                                    <option value="individual_customer">Individual Customer</option>
                                    <option value="entity_customer">Entity Customer</option>
                                </select>
                            </div>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer'">
                            <div class="form-group">
                                <label>First Name<h style="color: red">*</h></label>
                                {!! Form::text('first_name', null,['class' => 'form-control','required', 'v-model'=>'data.first_name']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Entity Name<h style="color: red">*</h></label>
                                {!! Form::text('entity_name', null,['class' => 'form-control','required', 'v-model'=>'data.entity_name']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Representative Full Name<h style="color: red">*</h></label>
                                {!! Form::text('representative_full_name', null,['class' => 'form-control','required', 'v-model'=>'data.representative_full_name']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer'">
                            <div class="form-group">
                                <label>Last Name<h style="color: red">*</h></label>
                                {!! Form::text('last_name', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Phone Number<h style="color: red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                    </div>
                                    {!! Form::text('phone', null, ['maxlength'=>"10", 'minlength'=>"8",'numberOnly'=>"true",'class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Email Address</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    </div>
                                  <input type="email" class="form-control" pattern="[a-zA-Z0-9.-_]{1,}@[a-zA-Z.-]{2,}[.]{1}[a-zA-Z]{2,}" 
                                        name="email" required value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Password<h style="color:red">*</h></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-lock"></i></span>
                                    </div>
                                    <input type="password" name="password" class="form-control" required value="{{ old('password') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                        <div class="form-group">
                            <label>Confirm Password</label><b style="color: red">*</b>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                                <input type="password" name="password_confirmation" class="form-control" required value="{{ old('password_confirmation') }}">
                            </div>
                        </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Customer Number<h style="color:red">*</h></label>
                                <div class="input-group">
                                    <input type="text" name="customer_no" class="form-control" required value="{{ old('customer_no') }}" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Contract Number</label>
                                <div class="input-group">
                                    {!! Form::text('contract_number', null,['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>
                      
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                {!! Form::label('contract_expriy_date',"Contract Expiry Date", ['class' => 'form-label']) !!}
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('contract_expriy_date', null,['class' => 'form-control','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Registration Number<h style="color: red">*</h></label>
                                {!! Form::text('registration_number', null,['class' => 'form-control','required', 'v-model'=>'data.registration_number']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Patent Number<h style="color: red">*</h></label>
                                {!! Form::text('patent_number', null,['class' => 'form-control','required', 'v-model'=>'data.patent_number']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer'">
                            <div class="form-group">
                                <label>ID Type<span style="color: red">*</span></label>
                                <select id="id_type" name="id_type" class="form-control" 
                                        style="width: 100%" required>
                                    <option value="NID">National ID</option>
                                    <option value="passport">Passport</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Representative Legal ID Type<span style="color: red">*</span></label>
                                <select id="represent_legal_id_type" name="represent_legal_id_type" class="form-control" 
                                        style="width: 100%" required>
                                    <option value="NID">National ID</option>
                                    <option value="passport">Passport</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Representative’s Legal ID Number</label>
                                <input type="text" name="represent_legal_id_number" id="represent_legal_id_number" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                {!! Form::label('represent_legal_id_date', __('Representative’s ID Issue Date'), ['class' => 'form-label']) !!}
                                <div class="input-group date">
                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fa fa-calendar"></i></span></div>
                                    {!! Form::text('represent_legal_id_date', null,['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer'">
                            <div class="form-group">
                                <label>ID Number<span style="color: red">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="id_number" class="form-control" required value="{{ old('id_number') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Credit Term (Days)</label>
                                {!! Form::text('credit_term', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Credit Limit (USD)</label>
                                {!! Form::text('credit_limit', null,['class' => 'form-control','required']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Gender<h style="color:red">*</h></label><br>
                                <input type="radio" name="gender" class="flat-red gender" value="1"
                                       checked required> @lang('fleet.male')&nbsp;
                                <input type="radio" name="gender" class="flat-red gender"
                                       value="0" required> @lang('fleet.female')
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>St Number / Customer's House Number</label>
                                {!! Form::text('st_house_number', null,['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>City / Province <span style="color: red">*</span></label>
                                <select id="province" name="province" class="form-control" 
                                        style="width: 100%" required>
                                    <option value="">-- Please Select City / Province --</option>
                                    <option value="">Phnom Penh</option>
                                    <option value="">Banteay Meanchey</option>
                                    <option value="">Battambang</option>
                                    <option value="">Banteay Meanchey</option>
                                    <option value="">Kampong Cham</option>
                                    <option value="">Kampong Chhnang</option>
                                    <option value="">Kampong Speu</option>
                                    <option value="">Kampot</option>
                                    <option value="">Kandal</option>
                                    <option value="">Kep</option>
                                    <option value="">Koh Kong</option>
                                    <option value="">Kratie</option>
                                    <option value="">Mondulkiri</option>
                                    <option value="">Oddor Meanchey</option>
                                    <option value="">Pailin</option>
                                    <option value="">Prey Veng</option>
                                    <option value="">Pursat</option>
                                    <option value="">Rattanakiri</option>
                                    <option value="">Siem Reap</option>
                                    <option value="">Sihanouk ville</option>
                                    <option value="">Stung Treng</option>
                                    <option value="">Svay Rieng</option>
                                    <option value="">Takeo</option>
                                    <option value="">Kampong Thom</option>
                                    <option value="">Preah Vihear</option>
                                    <option value="">Tbong Khmum</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>District <span style="color: red">*</span></label>
                                <select id="district" name="district" class="form-control" 
                                        style="width: 100%" required>
                                    <option value="">-- Please Select District --</option>
                                    <option value="">Chamkar Mon</option>
                                    <option value="">Doun Penh</option>
                                    <option value="">Prampir Makara</option>
                                    <option value="">Tuol Kouk</option>
                                    <option value="">Dangkao</option>
                                    <option value="">Mean Chey</option>
                                    <option value="">Russey Keo</option>
                                    <option value="">Sen Sok</option>
                                    <option value="">Pou Senchey</option>
                                    <option value="">Chrouy Changvar</option>
                                    <option value="">Prek Pnov</option>
                                    <option value="">Chbar Ampov</option>
                                    <option value="">Boeng Keng Kang</option>
                                    <option value="">Kamboul</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Commune <span style="color: red">*</span></label>
                                <select id="commune" name="commune" class="form-control" 
                                        style="width: 100%" required>
                                    <option value="">-- Please Select Commune --</option>
                                    <option value="">Chamkar Mon Section</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Village <span style="color: red">*</span></label>
                                <select id="village" name="village" class="form-control" 
                                        style="width: 100%" required>
                                    <option value="">-- Please Select Village --</option>
                                    <option value="">Chamkar Mon Section</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>BIlling Address</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    {!! Form::textarea('billing_address', null,['class' => 'form-control','size'=>'30x4','required']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Wholesaler's CID</label>
                                <select id="wholesaler_cid" name="wholesaler_cid" class="form-control" 
                                        style="width: 100%">
                                    <option value="">-- Please Select Wholesaler's CID --</option>
                                    <option value="">168</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Wholesaler's Name</label>
                                {!! Form::text('wholesaler_name', null,['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <div class="form-group">
                                <label>Customer Location Code</label>
                                {!! Form::text('customer_location_code', null,['class' => 'form-control']) !!}
                            </div>
                        </div>
                        <div class="col-md-4" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            {!! Form::label('customer_refer', __('Customer Referance'), ['class' => 'form-label','required']) !!}<span style="color: red">*</span>
                           <br>
                               <input type="file" name="icon" class="form-control" accept=".png, .jpg, .jpeg">
                        </div>
                        <div class="col-md-12 mt-3 mb-3" v-show="data.customer_type == 'individual_customer' || data.customer_type == 'entity_customer'">
                            <button type="submit" class="btn btn-success">Save</button>&nbsp;
                            <a href="{{url('customers')}}">
                                <button type="button" class="btn btn-secondary">Back</button>
                            </a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/js/moment.js') }}"></script>
    <script src="{{asset('assets/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/customer/create.js')) }}"></script>
    <script type="text/javascript">
        $('#id_issued_date, #id_expiry_date, #contract_expriy_date, #represent_legal_id_date').datepicker({
            todayHighlight: true,
            autoclose: true,
            format: 'dd-mm-yyyy'
        });
        
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
            checkboxClass: 'icheckbox_flat-green',
            radioClass: 'iradio_flat-green'
        });
    </script>
@endsection