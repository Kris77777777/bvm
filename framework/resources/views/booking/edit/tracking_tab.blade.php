<div class="tab-pane" id="tracking-tab">
    <div class="row card-body">
        <div class="col-md-12">
            <h4>Booking Tracking</h4>
            <div class="table-responsive">
                <table class="table">
                    <tbody>
                    @foreach($trackings as $tracking)
                        <tr>
                            <th width="300px">{{formatDateTime($tracking->created_at) }}</th>
                            <td>
                                <b>
                                    {{$tracking->user->name ?? 'System'}}
                                </b>
                                {!!   $tracking->message !!}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>