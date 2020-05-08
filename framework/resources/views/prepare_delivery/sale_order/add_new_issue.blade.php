<div :id="'so-issue-modal-' + booking_compartment.id" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">New Issue</h4>
                <button type="button" class="close" data-dismiss="modal">&times;
                </button>
            </div>
            <form :action="'{{ url('issue/sale_order_delivery') }}/' + booking_compartment.id" method="POST">
                <input type="hidden" value="{{ $data->id }}" name="delivery_id">
                <div class="modal-body">
                    <div class="row">
                        <label class="col-md-12" for="">Select One Trip Issue</label>
                        @foreach($trip_issues as $trip_issue)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="radio" name="trip_issue_id" class="flat-red" value="{{$trip_issue->id}}" @if($loop->index == 0) required @endif> <img src="{{ url('uploads/' . $trip_issue->icon) }}" style="width: 32px; height: 32px;"> {{ $trip_issue->name }} &nbsp; &nbsp; &nbsp;
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="form-group mt-2">
                        <div class="row">
                            <label class="col-md-12" for="">Note</label>
                            <textarea class="form-control col-md-12" name="note" row="5" style="resize: vertical;" placeholder="Note"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    @csrf
                    <button class="btn btn-success" type="submit">@lang('fleet.save')
                    </button>
                    <button type="button" class="btn btn-default"
                            data-dismiss="modal">@lang('fleet.close')</button>
                </div>
            </form>
        </div>
    </div>
</div>
