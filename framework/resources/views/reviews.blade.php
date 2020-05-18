@extends("layouts.app")
@section("breadcrumb")
    <li class="breadcrumb-item active">@lang('fleet.reviews')</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        @lang('fleet.reviews')
                    </h3>

                </div>

                <div class="card-body table-responsive">
                    <div class="row">
                        <div class="col-md-7">
                            {{--                            <form action="{{url('vendors')}}" method="get" class="form-inline pull-left">--}}
                            {{--                                <div class="form-group">--}}
                            {{--                                    <label for="sel1">Sort By ID:</label>--}}
                            {{--                                    <input type="hidden" name="search" value="{{ request()->get('search') }}" placeholder="Search">--}}
                            {{--                                    <input type="hidden" name="order" value="{{request('order')}}">--}}
                            {{--                                    <select class="form-control" name="sort" onchange="this.form.submit()">--}}
                            {{--                                        <option value="asc" {{ request()->get('sort') == 'asc' ? 'selected' : '' }}>Ascending</option>--}}
                            {{--                                        <option value="desc"  {{ request()->get('sort') == 'desc' ? 'selected' : '' }}>Descending</option>--}}

                            {{--                                    </select>--}}
                            {{--                                    <input type="hidden" name="page" value="{{request('page')}}">--}}
                            {{--                                </div>--}}
                            {{--                            </form>--}}
                        </div>
                        <div class="col-md-5" >
                            <form action="{{url('vendors')}}" method="GET" class="form-inline pull-right" id="search_form">
                                <div class="input-group">
                                    <input class="form-control" type="text" name="search" value="{{ request()->get('search') }}" placeholder="Search name">
                                    <input type="hidden" name="order" value="{{request('search')}}">
                                    <input type="hidden" name="sort" value="{{request('sort')}}">
                                    <input type="hidden" name="page" value="{{request('page')}}">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="submit" title="Search">
                                            <i class="icon-magnifier"></i>
                                            <span>Search</span>
                                        </button>
                                        <a href="{{url('vendors')}}" style="color: white" class="btn btn-danger">
                                            <i class="icon-refresh"></i>
                                            <span>Clear</span>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <br>
                    <table class="table table-bordered table-responsive-stack" style="padding-bottom: 25px">
                        <thead class="thead-inverse">
                        <tr id="tbl_head">
                            <th>@lang('fleet.user')</th>
                            <th>@lang('fleet.booking_id')</th>
                            <th>@lang('fleet.ratings')</th>
                            <th>@lang('fleet.review')</th>
                        </tr>
                        </thead>
                        <tbody id="tbl_body">
                        @forelse($data as $review)
                            <tr>
                                <td>{{$review->user->name}}</td>
                                <td>{{$review->booking_id}}</td>
                                <td>
                                    @php($flot=ltrim(($review->ratings - floor($review->ratings)),"0."))
                                    @for($i=1;$i<=$review->ratings;$i++)
                                        <i class="fa fa-star"></i>
                                    @endfor
                                    @if($flot>0 && $review->ratings<5)
                                        <i class="fa fa-star-half"></i>
                                    @endif
                                </td>
                                <td>{{$review->review_text}}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="999" class="text-center">No Record</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                    @include('layouts.paginate')
                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">@lang('fleet.delete')</h4>
                </div>
                <div class="modal-body">
                    <p>@lang('fleet.confirm_delete')</p>
                </div>
                <div class="modal-footer">


                    <button id="del_btn" class="btn btn-danger" type="button"
                            data-submit="">@lang('fleet.delete')</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->

@endsection

