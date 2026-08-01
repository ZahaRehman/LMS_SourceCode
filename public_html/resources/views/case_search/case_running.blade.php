@extends('case_search.layout')
@section('title','Case')


@section('content')

<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Cases</h3>
        </div>
    </div>


    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">

                <div class="x_content">

                    <div class="row">

                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">Case No: <span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="case_no">
                        </div>

                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">Case Year: <span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="case_year">
                        </div>

                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">From Next Date: <span class="text-danger"></span></label>
                            <input type="text" class="form-control dateFrom" id="date_from" readonly="">
                        </div>
                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">To Next Date: <span class="text-danger"></span></label>
                            <input type="text" class="form-control dateTo" id="date_to" readonly="">
                        </div>
                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <div class="case-margin-top-23"></div>
                            <a href="#" class="btn btn-danger" id="clear">Clear</a>
                            <button type="submit" id="search" class="btn btn-success"><i class="fa fa-search"></i> Search
                            </button>
                        </div>


                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">

                <div class="x_content">

                    <table id="case_list" class="table">
                        <thead>
                            <tr>
                                <th width=" 3%">No
                                </th>
                                <th width="15%">Case Detail</th>
                                <th width="30%">Court Detail</th>
                                <th width="20%">Petitioner vs Respondent</th>
                                <th width="10%">Registration</th>
                                <th width="10%">Case Age</th>
                                <th width="10%">Next Date</th>
                                <th width="9%">Status</th>
                                <th width="3%">Action</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        </div>


    </div>
</div>

<div class="modal fade" id="modal-case-priority" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="show_modal">

        </div>
    </div>
</div>

<div class="modal fade" id="modal-change-court" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="show_modal_transfer">

        </div>
    </div>
</div>

<div class="modal fade" id="modal-next-date" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" id="show_modal_next_date">

        </div>
    </div>
</div>

<input type="hidden" name="get_case_important_modal" id="get_case_important_modal" value="{{url('admin/getCaseImportantModal')}}">

<input type="hidden" name="get_case_next_modal" id="get_case_next_modal" value="{{url('admin/getNextDateModal')}}">

<input type="hidden" name="get_case_cort_modal" id="get_case_cort_modal" value="{{url('admin/getChangeCourtModal')}}">

<input type="hidden" name="case_url" id="case_url" value="{{ url('case-search/list') }}">

<input type="hidden" name="token-value" id="token-value" value="{{csrf_token()}}">

@endsection

@push('js')
<script src="{{asset('assets/js/case_search/case-datatable.js')}}"></script>
@endpush