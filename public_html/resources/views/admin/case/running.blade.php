@extends('admin.layout.app')
@section('title', 'Case')


@section('content')
    <style>
        #case_list {
            width: auto !important;
        }
    </style>
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Cases</h3>
            </div>

            <div class="title_right">
                <div class="form-group pull-right top_search">
                    @if ($adminHasPermition->can(['case_add']))
                        <a href="{{ route('case-running.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i>
                            Add Case</a>
                    @endif

                </div>
            </div>
        </div>
        @include('admin.court_types_view')

        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <form method="get" id="filter_data_form">
                        <div class="row">

                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Search in any field</label>
                                    <input type="text" class="form-control" id="keyword" name="keyword"
                                        placeholder="Search in any field" value="<?php print isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Zone</label>
                                    @if (!empty($districts) && count($districts) > 0)

                                        <select class="form-control" id="zone" name="zone">
                                            <option value="">All Zones</option>
                                            @foreach ($districts as $district)
                                                <?php if ($district->parent_id == 0) : ?>
                                                <option value="{{ $district->id }}" <?php print isset($_GET['zone']) && $district->id == $_GET['zone'] ? 'selected="selected"' : ''; ?>>
                                                    {{ $district->name }}</option>
                                                <?php endif; ?>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">District</label>
                                    @if (!empty($districts) && count($districts) > 0)

                                        <select class="form-control" id="district" name="district">
                                            <option value="">All Districts</option>
                                            @foreach ($districts as $district)
                                                <?php if ($district->parent_id > 0) : ?>
                                                <option value="{{ $district->id }}" <?php print isset($_GET['district']) && $district->id == $_GET['district'] ? 'selected="selected"' : ''; ?>>
                                                    {{ $district->name }}</option>
                                                <?php endif; ?>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Court Type</label>
                                    @if (!empty($court_types) && count($court_types) > 0)

                                        <select class="form-control" id="court_type" name="court_type">
                                            <option value="">Select court type</option>
                                            @foreach ($court_types as $court_type)
                                                <option value="{{ $court_type->id }}" <?php print isset($_GET['court_type']) && $court_type->id == $_GET['court_type'] ? 'selected="selected"' : ''; ?>>
                                                    {{ $court_type->court_type_name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Section</label>
                                    <select class="form-control" id="section" name="section">
                                        <option value="">All Sections</option>
                                        @foreach ($case_types as $case_types_row)
                                            <option value="{{ $case_types_row->id }}" <?php print isset($_GET['section']) && $case_types_row->id == $_GET['section'] ? 'selected="selected"' : ''; ?>>
                                                {{ $case_types_row->case_type_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Case Number</label>
                                    <input type="text" class="form-control" id="case_number" name="case_number"
                                        placeholder="Case Number" value="<?php print isset($_GET['case_number']) ? $_GET['case_number'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Nature of Property</label>
                                    <input type="text" class="form-control" id="property_nature" name="property_nature"
                                        placeholder="Case Number" value="<?php print isset($_GET['property_nature']) ? $_GET['property_nature'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Nature of Case</label>
                                    <input type="text" class="form-control" id="case_nature" name="case_nature"
                                        placeholder="Case Number" value="<?php print isset($_GET['case_nature']) ? $_GET['case_nature'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Date</label>
                                    <input type="date" class="form-control" id="document_date" name="document_date"
                                        placeholder="Court Order Date" value="<?php print isset($_GET['document_date']) ? $_GET['document_date'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Title</label>
                                    <input type="text" class="form-control" id="case_title" name="case_title"
                                        placeholder="Title" value="<?php print isset($_GET['case_title']) ? $_GET['case_title'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Stages Of Case</label>
                                    <select class="form-control" id="case_status" name="case_status">
                                        <option value="">All Stages</option>
                                        @foreach ($case_statuses as $case_statuses_row)
                                            <?php
                                            // for pending cases
                                            if ($screen_type == 'pending' && $case_statuses_row->id == 12) {
                                                continue;
                                            }
                                            
                                            // for decided cases
                                            if ($screen_type == 'decided' && $case_statuses_row->id != 12) {
                                                continue;
                                            }
                                            
                                            // for stay order
                                            if ($screen_type == 'stayorder' && $case_statuses_row->id != 13) {
                                                continue;
                                            }
                                            ?>
                                            <option value="{{ $case_statuses_row->id }}" <?php print isset($_GET['case_status']) && $case_statuses_row->id == $_GET['case_status'] ? 'selected="selected"' : ''; ?>>
                                                {{ $case_statuses_row->case_status_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number" style="display: block;">&nbsp</label>
                                    <input type="submit" class="btn btn-primary btn-block" id="search_submit"
                                        name="search_submit" placeholder="Search" />
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">

                    <div class="x_content">

                        <div class="" role="tabpanel" data-example-id="togglable-tabs">
                            {{-- <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">

                                <li role="presentation" class="{{ Request::is('admin/case-running') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-running') }}">Running Cases</a>
                                </li>

                                <li role="presentation" class="{{ Request::is('admin/case-important') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-important') }}">Direction / Priority Cases</a>
                                </li>

                                <li role="presentation" class="{{ Request::is('admin/case-nb') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-nb') }}">No Board Cases</a>
                                </li>

                                <li role="presentation" class="{{ Request::is('admin/case-archived') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-archived') }}">Dispose of Cases</a>
                                </li>

                                <li role="presentation" class="{{ Request::is('admin/case-age-one-year') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-age-one-year') }}">1 Year</a>
                                </li>

                                <li role="presentation"
                                    class="{{ Request::is('admin/case-age-three-year') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-age-three-year') }}">3 Year</a>
                                </li>

                                <li role="presentation"
                                    class="{{ Request::is('admin/case-age-five-year') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-age-five-year') }}">5 Year</a>
                                </li>

                                <li role="presentation"
                                    class="{{ Request::is('admin/case-age-ten-year') ? 'active' : '' }} ">
                                    <a href="{{ url('admin/case-age-ten-year') }}">10+ Year</a>
                                </li>

                            </ul> --}}

                        </div>

                        <table id="case_list" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Case No</th>
                                    <th>Case Title</th>
                                    <th>Court Name</th>
                                    <th>Nature Of Case</th>
                                    <th>Nature Of Property</th>
                                    <th>Value Of Property</th>
                                    <th>Location</th>
                                    <th>Zone</th>
                                    <th>District</th>
                                    <th>Filling Date</th>
                                    <th>Case Age</th>
                                    <th>Next Date</th>
                                    <th>Present Stage</th>
                                    <th>Action</th>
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

    <input type="hidden" name="get_case_important_modal" id="get_case_important_modal"
        value="{{ url('admin/getCaseImportantModal') }}">

    <input type="hidden" name="get_case_next_modal" id="get_case_next_modal"
        value="{{ url('admin/getNextDateModal') }}">

    <input type="hidden" name="get_case_cort_modal" id="get_case_cort_modal"
        value="{{ url('admin/getChangeCourtModal') }}">

    @if (isset($pendingCases))
        <input type="hidden" name="case_url" id="case_url" value="{{ url('admin/allCaseList?pending=1') }}">
    @elseif(isset($decidedCases))
        <input type="hidden" name="case_url" id="case_url" value="{{ url('admin/allCaseList?decided=1') }}">
    @elseif(isset($stayorderCases))
        <input type="hidden" name="case_url" id="case_url" value="{{ url('admin/allCaseList?stayorder=1') }}">
    @else
        <input type="hidden" name="case_url" id="case_url" value="{{ url('admin/allCaseList') }}">
    @endif

    <input type="hidden" name="token-value" id="token-value" value="{{ csrf_token() }}">

    <input type="hidden" name="date_format_datepiker" id="date_format_datepiker" value="{{ $date_format_datepiker }}">



@endsection

@push('js')
    <script src="{{ asset('assets/js/case/case-datatable.js') }}"></script>
@endpush
