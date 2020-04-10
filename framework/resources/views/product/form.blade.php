{{--"--}}
{{--@submit.prevent="submit()--}}
    {{ csrf_field() }}
    <div class="row card-body">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b style="color: red">*</b>
                <div class="col-xs-6">
                    <input type="text" name="product_name" required class="form-control" placeholder="Name">
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b style="color: red">*</b>
                <div class="col-xs-6">
                    <input type="text" name="product_code" required class="form-control" placeholder="Code" required >
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label class="col-xs-5 control-label">@lang('fleet.description')</label>
                <textarea class="form-control" name="product_description" rows="5" v-model="product.description" required ></textarea>
            </div>
        </div>
{{--        <div class="form-group form-md-line-input">--}}
{{--            <label class="control-label col-md-2">Image--}}
{{--                <span style="color: red">*</span>--}}
{{--            </label>--}}
{{--            <div class="col-md-10">--}}
{{--                <div class="fileinput fileinput-new" data-provides="fileinput">--}}
{{--                    <div class="fileinput-new thumbnail" style="width: 200px; height: 160px;">--}}
{{--                        <img id="thumb-image"--}}
{{--                             :src="product.image ? product.image :  (product.image ? product.image : '{{asset('image/noimage.png')}}')"--}}
{{--                             alt="" style="width:200px; height:150px"/>--}}
{{--                    </div>--}}
{{--                     <div class="fileinput-preview fileinput-exists thumbnail" ></div>--}}
{{--                    <div>--}}
{{--                        <p class="btn btn-primary btn-file">--}}
{{--                            <span> Select image </span>--}}
{{--                            <input type="file"--}}
{{--                                   name="product_image" data-vv-as="Image"--}}
{{--                                   v-validate="product.image ? null : 'required'"--}}
{{--                                   @change="onImageChange">--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}

        <div class="col-md-12">
            <label>Image</label><b style="color: red">*</b>
            <input type="file" name="product_image" class="form-control" required>
        </div>
            <div class="col-md-12"></div>
        <br>
        <div class="col-md-12">
            <button type="submit" class="btn btn-success">@lang(('fleet.saveProduct'))</button>
            <a href="{{url('product')}}"><button type="button" class="btn btn-secondary">Back</button></a>
        </div>
    </div>

