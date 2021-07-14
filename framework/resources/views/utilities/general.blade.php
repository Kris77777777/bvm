@extends('layouts.app')
@section("page-tile")
    <div class="page-title">
        <i class="nav-icon fa fa-gear float-left icon-title mt-2 mr-3" style="font-size: 27px;"></i>
        <h1>@lang('menu.settings')</h1>
    </div>
@endsection
@section("breadcrumb")
<li class="breadcrumb-item active">@lang('menu.settings')</li>
@endsection

@section('content')
    <div class="row" id="settings" v-cloak>
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">@lang('menu.settings')</h3>
                </div>
                <div class="card-body">
                    <p>The<b style="color:red;">*</b> field are required</p>
                    <form action="#" @submit.prevent="submit">

                        <div class="row form-group" 
                            :class="{'has-error' : errors.first('image')}">
                            <div class="col-md-12">
                                <label class="control-label">
                                    Logo
                                </label>
                                <single-image-uploader
                                    :error="error"
                                    label="Logo"
                                    size="{{ mediaSize('logo', 'size') }}"
                                    ph="{{ mediaSize('logo', 'ph') }}"
                                    pw="{{ mediaSize('logo', 'pw') }}"
                                    default-image="{{ asset('img/no-image.png') }}"
                                    :image="logo"
                                    v-model="data.logo"
                                ></single-image-uploader>
                            </div>
                        </div>

                        <div class="row form-group" 
                            :class="{'has-error' : errors.first('icon')}">
                            <div class="col-md-12">
                                <label class="control-label">
                                    Favicon
                                </label>
                                <single-image-uploader
                                    :error="error"
                                    label="Favicon"
                                    size="{{ mediaSize('favicon', 'size') }}"
                                    ph="{{ mediaSize('favicon', 'ph') }}"
                                    pw="{{ mediaSize('favicon', 'pw') }}"
                                    default-image="{{ asset('img/no-image.png') }}"
                                    :image="favicon"
                                    v-model="data.favicon"
                                ></single-image-uploader>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-6">
                                <label for="company_name">Name<span style="color: red">*</span></label>
                                <input type="text" 
                                    id="company_name"
                                    class="form-control"
                                    data-vv-as="Name"
                                    v-model="data.company_name"
                                    name="company_name"
                                    v-validate="'required'"/>

                                <span class="text-danger"> @{{errors.first('company_name')}} </span>
                            </div>

                            <div class="col-md-6">
                                <label for="email">Email Address<span style="color: red">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                    </div>
                                    <input type="text" 
                                        id="email"
                                        class="form-control"
                                        data-vv-as="Email Address"
                                        v-model="data.email"
                                        name="email"
                                        v-validate="'email|required'">
                                </div>
                                <span class="text-danger"> @{{errors.first('email')}} </span>
                            </div>

                            <div class="col-md-12">
                                <label for="billing_address">BIlling Address</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-address-book-o"></i></span>
                                    </div>
                                    <textarea 
                                        class="form-control"
                                        id="billing_address"
                                        rows="4"
                                        name="billing_address"
                                        v-model="data.billing_address">
                                    </textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mt-3 mb-3">
                                <button type="submit" class="btn btn-success">Save</button>&nbsp;
                                <a href="{{url('settings')}}">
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

@section("script")
    <script>
        const data = <?php echo json_encode($data) ?>;
    </script>
    <script src="{{ url('framework/public'. mix('dist/js/app.js')) }}"></script>
    <script src="{{ url('framework/public'.mix('dist/js/setting/general.js')) }}"></script>
@endsection