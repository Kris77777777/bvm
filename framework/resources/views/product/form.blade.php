 {{ csrf_field() }}
    <div class="row card-body">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-xs-5 control-label">@lang('fleet.product_name')</label><b style="color: red">*</b>
                <div class="col-xs-6">
                    <input type="text" name="product_name" required class="form-control" placeholder="Enter name">
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-xs-5 control-label">@lang('fleet.product_code')</label><b style="color: red">*</b>
                <div class="col-xs-6">
                    <input type="text" name="product_code" required class="form-control" placeholder="Enter code" required >
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label class="col-xs-5 control-label">@lang('fleet.description')</label>
                <textarea class="form-control" name="product_description" rows="5" v-model="product.description" ></textarea>
            </div>
        </div>
        <div class="col-md-12">
            <label>Image</label><b style="color: red">*</b>
            <input type="file" name="product_image" class="form-control" required  accept=".png, .jpg, .jpeg">
        </div>
{{--            <div class="col-md-12"></div>--}}
{{--        <br>--}}
{{--        <div class="col-md-12">--}}
{{--            <button type="submit" class="btn btn-success">@lang(('fleet.saveProduct'))</button>--}}
{{--            <a href="{{url('product')}}"><button type="button" class="btn btn-secondary">Back</button></a>--}}
{{--        </div>--}}
    </div>

