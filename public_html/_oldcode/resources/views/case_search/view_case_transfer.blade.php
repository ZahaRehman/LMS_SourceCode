@extends('case_search.layout')
@section('title','Case Transfer')
@section('content')

@include('case_search.case_headers_heading')
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">

            <div class="x_content">
                <div class="x_title">
                    <h2> Case</h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li>

                            <a class="card-header-color " href="{{url('admin/case-running-download/'.$case_id.'/download')}}" title="Download case file"><i class="fa fa-download fa-2x"></i></a>
                        </li>
                        <li>
                            <a class="card-header-color " href="{{url('admin/case-running-download/'.$case_id.'/print')}}" title="Print case file" target="_blank"><i class="fa fa-print fa-2x"></i></a>
                        </li>

                    </ul>
                    <div class="clearfix"></div>
                </div>

                <br>
                <div class="" role="tabpanel" data-example-id="togglable-tabs">
                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                        <li role="presentation" class="@if(Request::segment(2)=='case-running')active @ else @endif"><a href="{{route('case-search.show',$case_id)}}">Detail</a>
                        </li>
                        <li role="presentation" class="@if(Request::segment(2)=='case-history')active @ else @endif"><a href="{{url( 'case-search/case-history/'.$case_id)}}">History</a>

                        </li>
                        <li role="presentation" class="@if(Request::segment(2)=='case-transfer')active @ else @endif"><a href="{{url('case-search/case-transfer/'.$case_id)}}">Transfer</a>
                        </li>
                        <li role="presentation" class="@if(Request::segment(2)=='case-documents')active @ else @endif"><a href="{{url('admin/case-documents/'.$case_id)}}">Documents</a>
                        </li>
                    </ul>

                </div>

                <table id="case_transfer_list" class="table row-border">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Registration No.</th>
                            <th width="15%">Transfer Date</th>
                            <th width="25%">From Court Number and Judge</th>
                            <th width="30%">To Court Number and Judge</th>

                        </tr>
                    </thead>

                </table>

            </div>
        </div>
    </div>


</div>

<div id="load-modal"></div>
<input type="hidden" name="token-value" id="token-value" value="{{csrf_token()}}">
<input type="hidden" name="case_ids" id="case_ids" value="{{$case_id}}">
<input type="hidden" name="allCaseTransferLists" id="allCaseTransferLists" value="{{ url('case-search/allCaseTransferList') }}">

@endsection
@push('js')
<script src="{{asset('assets/js/case/case-transfer-datatable.js')}}"></script>
@endpush