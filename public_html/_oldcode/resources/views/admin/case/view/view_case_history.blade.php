@extends('admin.layout.app')
@section('title','Case History')
@section('content')

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">

            <div class="x_content">
                @include('admin.case.view.card_header2')
                <table id="case_history_list" class="table row-border">
                    <thead>
                        <tr>

                            <th width="20px">S.No</th>
                            <th width="50px">Date</th>
                            <th>Diary</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>


</div>

<div id="load-modal"></div>

<div id="remarkModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Modal Header</h4>
            </div>
            <div class="modal-body">

            </div>
        </div>

    </div>
</div>
<input type="hidden" name="token-value" id="token-value" value="{{csrf_token()}}">
<input type="hidden" name="case_ids" id="case_ids" value="{{$case_id}}">
<input type="hidden" name="allCaseHistoryList" id="allCaseHistoryList" value="{{ url('admin/allCaseHistoryList') }}">

@endsection
@push('js')
<script src="{{asset('assets/js/case/case-history-datatable.js')}}"></script>
@endpush