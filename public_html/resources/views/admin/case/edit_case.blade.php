@extends('admin.layout.app')
@section('title', 'Case Edit')


@section('content')

    <div class="page-title">
        <div class="title_left">
            <h3>Edit Case</h3>
        </div>

        <div class="title_right">
            <div class="form-group pull-right top_search">
                <a href="{{ route('case-running.index') }}" class="btn btn-primary">Back</a>

            </div>
        </div>
    </div>
    <!------------------------------------------------ ROW 1-------------------------------------------- -->


    <form method="post" name="add_case" id="add_case" action="{{ route('case-running.update', $case->id) }}" class="">


        @csrf()
        @method('patch')
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Plaintiff / Defendant Detail</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">

                            <div class="col-md-9">
                                <div class="form-group">
                                    <label class="discount_text "><b class="case_title">Case Title </b><span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="case_title" name="case_title" data-rule-required="true"
                                        data-msg-required="Please enter case title." class="form-control"
                                        value="{{ $case->case_title }}" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="discount_text "><b class="case_title">Nature Of Case </b><span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="case_nature" name="case_nature" data-rule-required="true"
                                        data-msg-required="Please enter case title." class="form-control"
                                        value="{{ $case->case_nature }}" />
                                </div>
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <!-- <br><br> -->
                                <label>Select Case Type <span class="text-danger">*</span></label><br />
                                <input type="radio" id="test1" name="position" value="Petitioner"
                                    {{ !empty($case) && $case->client_position == 'Petitioner' ? 'checked' : '' }}>&nbsp;&nbsp;Petitioner
                                / Plaintiff
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" id="test2" name="position" value="Respondent"
                                    {{ !empty($case) && $case->client_position == 'Respondent' ? 'checked' : '' }}>&nbsp;&nbsp;Respondent
                                / Defendant
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="client_name">
                                    <span class="position_client_name">Plaintiff / Defendant</span>
                                    {{-- <span class="text-danger">*</span> --}}
                                </label>
                                <input type="text" class="form-control" value="{{ $case->advo_client_id }}"
                                    name="client_name" id="client_name_new" />
                                {{-- <select class="form-control" name="client_name" id="client_name">
                                    <option value="">Select Plaintiff / Defendant</option>
                                    @foreach ($client_list as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $case->advo_client_id ? 'selected' : '' }}>{{ $list->name }}
                                        </option>
                                    @endforeach
                                </select> --}}
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="client_name">
                                    <span class="party_name">Respondent / Defendant Name</span>
                                    {{-- <span class="text-danger">*</span> --}}
                                </label>
                                <input type="text" class="form-control" value="{{ $case->party_name }}" name="party_name"
                                    id="party_name_new" />
                                {{-- <select class="form-control" name="party_name" id="party_name">
                                    <option value="">Select Plaintiff / Defendant</option>
                                    @foreach ($client_list as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $case->party_name ? 'selected' : '' }}>{{ $list->name }}
                                        </option>
                                    @endforeach
                                </select> --}}
                            </div>

                            {{-- <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="client_name"><span class="position_client_name">Plaintiff / Defendant</span>
                                    <span class="text-danger">*</span></label>
                                <select class="form-control" name="client_name" id="client_name">
                                    <option value="">Select Plaintiff / Defendant</option>
                                    @foreach ($client_list as $list)
                                        <option value="{{ $list->id }}"
                                            {{ $list->id == $case->advo_client_id ? 'selected' : '' }}>{{ $list->name }}
                                        </option>
                                    @endforeach
                                </select>

                            </div> --}}

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="petitioner_lawyer_new">
                                    <span class="petitioner_lawyer_new">Petitioner / Plaintiff Advocate</span>
                                </label>
                                <input type="text" class="form-control" name="petitioner_lawyer_new"
                                    id="petitioner_lawyer_new" value="{{ $case->petitioner_lawyer }}" />
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="respondent_lawyer_new">
                                    <span class="respondent_lawyer_new">Respondent / Defendant Advocate</span>
                                </label>
                                <input type="text" class="form-control" name="respondent_lawyer_new"
                                    id="respondent_lawyer_new" value="{{ $case->respondent_lawyer }}" />
                            </div>
                        </div>


                        <?php
                        /*
                        <div class="repeater">
                            <div data-repeater-list="parties_detail">
                                @foreach ($parties as $party)
                                    <div data-repeater-item>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="contct-info">
                                                    <div class="form-group">
                                                        <label class="discount_text position_name"></label>
                                                        <input type="text" id="party_name" name="party_name"
                                                            data-rule-required="true" data-msg-required="Please enter name."
                                                            class="form-control" value="{{ $party->party_name }}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="contct-info">
                                                    <div class="form-group">
                                                        <label class="discount_text position_advo"></label>
                                                        @if (!empty($vendors_list) && count($vendors_list) > 0)
                                                            <select class="form-control selct2-width-100"
                                                                name="party_advocate" id="party_Lawyer">
                                                                <option value="">Select client</option>
                                                                @foreach ($vendors_list as $vendor)
                                                                    <option value="{{ $vendor->id }}"
                                                                        {{ $vendor->id == $party->party_advocate ? 'selected' : '' }}>
                                                                        {{ $vendor->first_name }}
                                                                        {{ $vendor->middle_name }}
                                                                        {{ $vendor->last_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        @endif
                                                        <!-- <input type="text" id="party_advocate" name="party_advocate" data-rule-required="true" data-msg-required="Please enter lawyer name." class="form-control" value="{{ $party->party_advocate }}"> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="contct-info">
                                                    <div class="form-group">
                                                        <div class="case-margin-top-23"></div>

                                                        <button type="button" data-repeater-delete type="button"
                                                            class="btn btn-danger waves-effect waves-light"><i
                                                                class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                    </div>
                                @endforeach
                            </div>
                            <button data-repeater-create type="button" value="Add New"
                                class="btn btn-success waves-effect waves-light btn btn-success-edit" type="button"
                                style="display: none;">
                                <i class="fa fa-plus" aria-hidden="true"></i>&nbsp;Add More
                            </button>
                        </div>
                        */
                        ?>


                    </div>
                </div>

            </div>

        </div>
        <!------------------------------------------------------- End ROw --------------------------------------------->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Case Detail</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="row">

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">Case ID</label>
                                <input type="text" id="cc_cid" name="cc_cid" readonly="readonly"
                                    placeholder="{{ $case->id }}" class="form-control">
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case No <span class="text-danger">*</span></label>
                                <input type="text" value="{{ $case->case_number ?? '' }}" id="case_no"
                                    name="case_no" class="form-control">
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case Year</label>

                                <select id="cc_case_year" name="cc_case_year" class="form-control">
                                    {{ $last = date('Y') + 1 }}
                                    {{ $now = 1947 }}
                                    @for ($i = $now; $i < $last; $i++)
                                        @if ($case->case_year == $i)
                                            <option value="{{ $i }}" selected="selected">{{ $i }}
                                            </option>
                                        @else
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endif
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="case_type" name="case_type"
                                    onchange="getCaseSubType(this.value);">
                                    <option value="">Select case type</option>
                                    @foreach ($caseTypes as $caseType)
                                        <option value="{{ $caseType->id }}"
                                            {{ !empty($case) && $case->case_types == $caseType->id ? 'selected' : '' }}>
                                            {{ $caseType->case_type_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case Sub Type <span class="text-danger"></span></label>
                                <select class="form-control" id="case_sub_type" name="case_sub_type">
                                    @foreach ($caseSubTypes as $caseSubType)
                                        <option value="{{ $caseSubType->id }}"
                                            {{ !empty($case) && $case->case_sub_type == $caseSubType->id ? 'selected' : '' }}>
                                            {{ $caseSubType->case_type_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Stage of Case <span class="text-danger">*</span></label>
                                <select class="form-control" id="case_status" name="case_status">
                                    <option value="">Select case status</option>
                                    @foreach ($caseStatuses as $caseStatus)
                                        <option value="{{ $caseStatus->id }}"
                                            myvalue="{{ $caseStatus->case_status_name }}"
                                            {{ !empty($case) && $case->case_status == $caseStatus->id ? 'selected' : '' }}>
                                            {{ $caseStatus->case_status_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Stage Priority <span class="text-danger">*</span></label>
                                <br>
                                <input type="radio" id="priority-urgent" name="priority" value="Urgent"
                                    {{ !empty($case) && $case->priority == 'Urgent' ? 'checked' : '' }}>&nbsp;&nbsp;Urgent
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" id="priority-ordinary" name="priority" value="Ordinary"
                                    {{ !empty($case) && $case->priority == 'Ordinary' ? 'checked' : '' }}>&nbsp;&nbsp;Ordinary
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Court Type<span class="text-danger">*</span></label>
                                <select class="form-control" id="court_type" name="court_type"
                                    onchange="getCourt(this.value);">
                                    <option value="">Select court type</option>
                                    @foreach ($courtTypes as $courtType)
                                        <option value="{{ $courtType->id }}"
                                            {{ !empty($case) && $case->court_type == $courtType->id ? 'selected' : '' }}>
                                            {{ $courtType->court_type_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Judge <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="judge_type" name="judge_type">
                                    <option value="">Select judge</option>
                                    @foreach ($judges as $judge)
                                        <option value="{{ $judge->id }}"
                                            {{ !empty($case) && $case->judge_type == $judge->id ? 'selected' : '' }}>
                                            {{ $judge->judge_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Act <span class="text-danger">*</span></label>
                                <input type="text" id="act" name="act" class="form-control"
                                    value="{{ $case->act ?? 'the Evacuee Trust Properties (management and dispoasl) act 1975' }}">
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">Filing Number <span class="text-danger">*</span></label>
                                <input type="text" id="filing_number" name="filing_number" class="form-control"
                                    value="{{ $case->filing_number }}">
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Filing date <span class="text-danger">*</span></label>
                                <input type="text" id="filing_date" name="filing_date"
                                    class="form-control datetimepickerfilingdate" readonly=""
                                    value="{{ date($date_format_laravel, strtotime($case->filing_date)) }}">
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">First Hearing Date <span class="text-danger">*</span></label>
                                <input type="text" id="next_date" name="next_date"
                                    class="form-control datetimepickernextdate" readonly=""
                                    value="{{ date($date_format_laravel, strtotime($case->next_date)) }}">
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Zone<span class="text-danger">*</span></label>
                                <select class="form-control" id="court_zone" name="court_zone">
                                    <option value="">All Zones</option>
                                    @foreach ($districts as $district)
                                        <?php if ($district->parent_id == 0) : ?>
                                        <option value="{{ $district->id }}"
                                            {{ !empty($case) && $case->court_zone == $district->id ? 'selected' : '' }}>
                                            {{ $district->name }}</option>
                                        <?php endif; ?>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">District<span class="text-danger">*</span></label>
                                <select class="form-control" id="court_district" name="court_district">
                                    <option value="">All Districts</option>
                                    @foreach ($districtsByZones['districts'] as $zoneID => $districtsByZonesData)
                                        <?php $zoneSelected = $districtsByZones['zones'][$zoneID]; ?>
                                        <optgroup label="{{ $zoneSelected->name }}">
                                            @foreach ($districtsByZonesData as $district)
                                                <option value="{{ $district->id }}"
                                                    {{ !empty($case) && $case->court_district == $district->id ? 'selected' : '' }}>
                                                    {{ $district->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row" style="display: none;">
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">Registration Number <span class="text-danger">*</span></label>
                                <input type="text" id="registration_number" name="registration_number"
                                    class="form-control" value="{{ $case->registration_number }}">
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">Registration date <span class="text-danger">*</span></label>
                                <input type="text" id="filiregistration_dateng_date" name="registration_date"
                                    class="form-control datetimepickerregdate" readonly=""
                                    value="{{ date($date_format_laravel, strtotime($case->registration_date)) }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">CNR Number <span class="text-danger"></span></label>
                                <input type="text" value="{{ $case->cnr_number }}" id="cnr_number" name="cnr_number"
                                    class="form-control">
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Remarks <span class="text-danger"></span></label>
                                <textarea id="description" name="description" class="form-control">{{ $case->description ?? '' }}</textarea>
                            </div>
                        </div>


                    </div>
                </div>

            </div>

        </div>
        <!------------------------------------------------------- End ROw --------------------------------------------->
        <div class="row" style="display: none;">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Court Detail</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="row">
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Court no <span class="text-danger">*</span></label>
                                <input type="text" value="{{ $case->court_no ?? '' }}" id="court_no"
                                    name="court_no" class="form-control">
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Court <span class="text-danger">*</span></label>
                                <select class="form-control" id="court_name" name="court_name">
                                    @foreach ($courts as $court)
                                        <option value="{{ $court->id }}"
                                            {{ !empty($case) && $case->court == $court->id ? 'selected' : '' }}>
                                            {{ $court->court_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Judge Name <span class="text-danger"></span></label>
                                <input type="text" id="judge_name" name="judge_name"
                                    value="{{ $case->judge_name ?? '' }}" class="form-control">
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Remarks <span class="text-danger"></span></label>
                                <textarea id="remarks" name="remarks" class="form-control">{{ $case->remark ?? '' }}</textarea>

                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Property Details</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="row">

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_number">Nature Of Trust</label>
                                <input type="text" value="{{ $case->property_nature }}" id="property_nature"
                                    name="property_nature" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="demand_number">Demand Number</label>
                                <input type="text" value="{{ $case->demand_number }}" id="demand_number"
                                    name="demand_number" class="form-control">
                            </div>

                            <div class="col-md-9 col-sm-12 col-xs-12 form-group">
                                <label for="property_number">Full Address / Location</label>
                                <input type="text" value="{{ $case->demand_number }}" id="property_full_address"
                                    name="property_full_address" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_number">Property Number</label>
                                <input type="text" value="{{ $case->property_number }}" id="property_number"
                                    name="property_number" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_size">Property Size</label>

                                <input type="text" value="{{ $case->property_size ?? '' }}" id="property_size"
                                    name="property_size" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_size_type">Property Size Type</label>

                                <select id="property_size_type" name="property_size_type" class="form-control">
                                    <option value="">Select Property Type</option>
                                    @foreach ($propertySizeTypes as $propertySizeType)
                                        <option value="{{ $propertySizeType->id }}"
                                            {{ !empty($case) && $case->property_size_type == $propertySizeType->id ? 'selected' : '' }}>
                                            {{ $propertySizeType->property_size_name }}</option>
                                    @endforeach
                                </select>

                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Khasra Number</label>
                                <input type="text" value="{{ $case->khasra_number ?? '' }}" id="khasra_number"
                                    name="khasra_number" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Khatuni Number</label>
                                <input type="text" value="{{ $case->khatuni_number ?? '' }}" id="khatuni_number"
                                    name="khatuni_number" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Property Type</label>

                                <select id="property_type" name="property_type" class="form-control">
                                    <option value="">Select Property Type</option>
                                    @foreach ($propertyTypes as $propertyType)
                                        <option value="{{ $propertyType->id }}"
                                            {{ !empty($case) && $case->property_type == $propertyType->id ? 'selected' : '' }}>
                                            {{ $propertyType->property_type_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Taluka</label>
                                <input type="text" value="{{ $case->taluka ?? '' }}" id="taluka" name="taluka"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Block / Sector</label>
                                <input type="text" value="{{ $case->block_sector ?? '' }}" id="block_sector"
                                    name="block_sector" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Village</label>
                                <input type="text" value="{{ $case->village ?? '' }}" id="village" name="village"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">District</label>
                                <input type="text" value="{{ $case->district ?? '' }}" id="district"
                                    name="district" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">City</label>
                                <input type="text" value="{{ $case->city ?? '' }}" id="city" name="city"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Province</label>
                                <input type="text" value="{{ $case->province ?? '' }}" id="province"
                                    name="province" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Value Of Property</label>
                                <input type="text" value="{{ $case->value_of_property ?? '' }}"
                                    id="value_of_property" name="value_of_property" class="form-control">
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Miscellaneous Application (CMA)</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S.no</th>
                                            <th>Applicant</th>
                                            <th>Application Date</th>
                                            <th>Section of Application</th>
                                            <th>Law</th>
                                            <th>Status</th>
                                            <th>&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td><input type="text" value="" id="ma_cma-applicant-1"
                                                    name="ma_cma[applicant][]" class="form-control"></td>
                                            <td><input type="date" value="" id="ma_cma-application-date-1"
                                                    name="ma_cma[application_date][]" class="form-control cc-datepicker">
                                            </td>
                                            <td><input type="text" value="" id="ma_cma-section-application-1"
                                                    name="ma_cma[section_application][]" class="form-control"></td>
                                            <td><input type="text" value="" id="ma_cma-law-1"
                                                    name="ma_cma[law][]" class="form-control"></td>
                                            <td>
                                                <select class="form-control" id="ma_cma-status-1"
                                                    name="ma_cma[status][]">
                                                    <option value="0">Pending</option>
                                                    <option value="1">Accepted</option>
                                                    <option value="2">Disposed off</option>
                                                </select>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0);" class="btn btn-primary btn-xs">x</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="7">
                                                <a href="javascript:void(0);" class="btn btn-primary btn-xs">Add More</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="row" style="display: none;">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>FIR Details</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="row">

                            <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Police Station <span class="text-danger"></span></label>
                                <input type="text" id="police_station" name="police_station" class="form-control"
                                    value="{{ $case->police_station ?? '' }}">
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">FIR Number <span class="text-danger"></span></label>
                                <input type="text" value="{{ $case->fir_number ?? '' }}" id="fir_number"
                                    name="fir_number" class="form-control">
                            </div>


                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">FIR Date <span class="text-danger"></span></label>
                                <input type="text" id="fir_date" name="fir_date"
                                    class="form-control datetimepickerregdate" readonly=""
                                    value="@php if($case->fir_date!=null){ @endphp {{ date($date_format_laravel, strtotime($case->fir_date)) }} @php } @endphp">
                            </div>
                        </div>


                    </div>
                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-md-12 col-sm-12 col-xs-12" style="display: none;">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Task Assign</h2>

                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">

                        <div class="row">


                            <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Users</label>
                                <select multiple class="form-control" id="assigned_to" name="assigned_to[]">
                                    @foreach ($users as $key => $val)
                                        <option value="{{ $val->id }}"
                                            @if (in_array($val->id, $user_ids)) selected="" @endif>
                                            {{ $val->first_name . ' ' . $val->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>


                    </div>
                </div>

            </div>
            <div class="form-group pull-right">
                <div class="col-md-12 col-sm-6 col-xs-12">


                    <a class="btn btn-danger" href="{{ route('case-running.index') }}">Cancel</a>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save" id="show_loader"></i>&nbsp;Save
                    </button>
                </div>

            </div>
            <br>

        </div>
    </form>
    <input type="hidden" name="date_format_datepiker" id="date_format_datepiker" value="{{ $date_format_datepiker }}">

    <input type="hidden" name="getCaseSubType" id="getCaseSubType" value="{{ url('getCaseSubType') }}">

    <input type="hidden" name="getCourt" id="getCourt" value="{{ url('getCourt') }}">
@endsection

@push('js')
    <script src="{{ asset('assets/js/case/case-add-validation.js') }}"></script>
    <script src="{{ asset('assets/admin/js/repeter/repeater.js') }}"></script>
@endpush
