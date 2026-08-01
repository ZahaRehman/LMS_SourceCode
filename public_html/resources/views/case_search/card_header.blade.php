<div class="x_title">
    <h2> Case</h2>
    <ul class="nav navbar-right panel_toolbox">
        <li>
            <a class="card-header-color" href="{{url('admin/case-running-download/'.$case->case_id.'/download')}}" title="Download case file"><i class="fa fa-download fa-2x "></i></a>
        </li>
        <li>
            <a class="card-header-color" href="{{url('admin/case-running-download/'.$case->case_id.'/print')}}" title="Print case file" target="_blank"><i class="fa fa-print fa-2x"></i></a>
        </li>

    </ul>
    <div class="clearfix"></div>
</div>

<br>
<div class="" role="tabpanel" data-example-id="togglable-tabs">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
        <li role="presentation" class="@if(Request::segment(2)=='case-running')active @ else @endif"><a href="{{route('case-search.show',$case->case_id)}}">Detail</a>
        </li>
        <li role="presentation" class="@if(Request::segment(4)=='histroy')active @ else @endif"><a href="{{url( 'case-search/case-history/'.$case->case_id)}}">History</a>

        </li>
        <li role="presentation" class="@if(Request::segment(4)=='transfer')active @ else @endif"><a href="{{url('case-search/case-transfer/'.$case->case_id)}}">Transfer</a>
        </li>
    </ul>

</div>