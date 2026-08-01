@extends('admin.layout.app')
@section('title', 'Case Create')


@section('content')

    <div class="page-title">
        <div class="title_left">
            <h3>Add Case</h3>
        </div>

        <div class="title_right">
            <div class="form-group pull-right top_search">
                <a href="{{ route('case-running.index') }}" class="btn btn-primary">Back</a>

            </div>
        </div>
    </div>
    <!------------------------------------------------ ROW 1-------------------------------------------- -->


    <form method="post" name="add_case" id="add_case" action="{{ route('case-running.store') }}" class="">
        @csrf()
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
                                        data-msg-required="Please enter case title." class="form-control" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="discount_text "><b class="case_title">Nature Of Case </b><span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="case_nature" name="case_nature" data-rule-required="true"
                                        data-msg-required="Please enter case title." class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <!-- <br><br> -->
                                <label>
                                    Select Case Type
                                    {{-- <span class="text-danger">*</span> --}}
                                </label>
                                <br />
                                <input type="radio" id="test1" name="position" value="Petitioner"
                                    checked>&nbsp;&nbsp;Petitioner / Plaintiff
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" id="test2" name="position"
                                    value="Respondent">&nbsp;&nbsp;Respondent / Defendant
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="client_name">
                                    <span class="position_client_name">Plaintiff / Defendant</span>
                                    {{-- <span class="text-danger">*</span> --}}
                                </label>
                                <input type="text" class="form-control" name="client_name" id="client_name_new" />
                                {{-- <select class="form-control" name="client_name" id="client_name">
                                    <option value="">Select Plaintiff / Defendant</option>
                                    @foreach ($client_list as $list)
                                        <option value="{{ $list->id }}">{{ $list->name }}</option>
                                    @endforeach
                                </select> --}}
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="client_name">
                                    <span class="party_name">Respondent / Defendant Name</span>
                                    {{-- <span class="text-danger">*</span> --}}
                                </label>
                                <input type="text" class="form-control" name="party_name" id="party_name_new" />
                                {{-- <select class="form-control" name="party_name" id="party_name">
                                    <option value="">Select Plaintiff / Defendant</option>
                                    @foreach ($client_list as $list)
                                        <option value="{{ $list->id }}">{{ $list->name }}</option>
                                    @endforeach
                                </select> --}}
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="petitioner_lawyer_new">
                                    <span class="petitioner_lawyer_new">Petitioner / Plaintiff Advocate</span>
                                </label>
                                <input type="text" class="form-control" name="petitioner_lawyer_new" id="petitioner_lawyer_new" />
                            </div>

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="respondent_lawyer_new">
                                    <span class="respondent_lawyer_new">Respondent / Defendant Advocate</span>
                                </label>
                                <input type="text" class="form-control" name="respondent_lawyer_new" id="respondent_lawyer_new" />
                            </div>
                        </div>

                        <div class="repeater" style="display: none;">
                            <div data-repeater-list="parties_detail">
                                <div data-repeater-item>
                                    <div class="row">
                                        <?php /*
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="discount_text "> <b class="position_name">Respondent / Defendant Name </b><span class="text-danger">*</span></label>
                                            <input type="text" id="party_name" name="party_name" data-rule-required="true" data-msg-required="Please enter name." class="form-control" value="ETPB" readonly />
                                        </div>
                                    </div>
                                    */
                                        ?>

                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label class="discount_text "><b class="position_advo">Respondent /
                                                        Defendant Lawyer</b><span class="text-danger">*</span></label>
                                                @if (!empty($vendors_list) && count($vendors_list) > 0)
                                                    <select class="form-control selct2-width-100" name="party_advocate"
                                                        id="party_Lawyer">
                                                        <option value="">Select client</option>
                                                        @foreach ($vendors_list as $vendor)
                                                            <option value="{{ $vendor->id }}">{{ $vendor->first_name }}
                                                                {{ $vendor->middle_name }} {{ $vendor->last_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="case-margin-top-23"></div>
                                                <button type="button" data-repeater-delete type="button"
                                                    class="btn btn-danger waves-effect waves-light"><i class="fa fa-trash-o"
                                                        aria-hidden="true"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                            <button data-repeater-create type="button" value="Add New"
                                class="btn btn-success waves-effect waves-light btn btn-success-edit" type="button"
                                style="display: none;">
                                <i class="fa fa-plus" aria-hidden="true"></i>&nbsp;Add More
                            </button>
                        </div>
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
                                    placeholder="Auto generate" class="form-control">
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case No <span class="text-danger">*</span></label>
                                <input type="text" id="case_no" name="case_no" class="form-control">
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case Year</label>
                                <select id="cc_case_year" name="cc_case_year" class="form-control">
                                    {{ $last = date('Y') + 1 }}
                                    {{ $now = 1947 }}
                                    @for ($i = $now; $i < $last; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="case_type" name="case_type"
                                    onchange="getCaseSubType(this.value);">
                                    <option value="">Select case type</option>
                                    @foreach ($caseTypes as $caseType)
                                        <option value="{{ $caseType->id }}">{{ $caseType->case_type_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Case Sub Type <span class="text-danger"></span></label>
                                <select class="form-control" id="case_sub_type" name="case_sub_type"></select>
                            </div>

                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Stage of Case <span class="text-danger">*</span></label>
                                <select class="form-control" id="case_status" name="case_status">
                                    <option value="">Select case status</option>
                                    @foreach ($caseStatuses as $caseStatus)
                                        <option value="{{ $caseStatus->id }}">{{ $caseStatus->case_status_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Stage Priority <span class="text-danger">*</span></label>
                                <br>
                                <div style="margin-top: 6px;">
                                    <input type="radio" id="test3" name="priority"
                                        value="Urgent">&nbsp;&nbsp;Urgent &nbsp;&nbsp;
                                    <input type="radio" id="test4" name="priority" value="Ordinary"
                                        checked>&nbsp;&nbsp;Ordinary
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Court Type<span class="text-danger">*</span></label>
                                <select class="form-control" id="court_type" name="court_type"
                                    onchange="getCourt(this.value);">
                                    <option value="">Select court type</option>
                                    @foreach ($courtTypes as $courtType)
                                        <option value="{{ $courtType->id }}">{{ $courtType->court_type_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Judge <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="judge_type" name="judge_type">
                                    <option value="">Select judge type</option>
                                    @foreach ($judges as $judge)
                                        <option value="{{ $judge->id }}">{{ $judge->judge_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Act <span class="text-danger">*</span></label>
                                <input type="text" id="act" name="act" class="form-control"
                                    value="the Evacuee Trust Properties (management and dispoasl) act 1975" />
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">Filing Number <span class="text-danger">*</span></label>
                                <input type="text" id="filing_number" name="filing_number" class="form-control">
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Filing date <span class="text-danger">*</span></label>
                                <input type="text" id="filing_date" name="filing_date"
                                    class="form-control datetimepickerfilingdate" readonly="">
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">First Hearing Date <span class="text-danger">*</span></label>
                                <input type="text" id="next_date" name="next_date"
                                    class="form-control datetimepickernextdate" readonly="">
                            </div>
                            <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Zone<span class="text-danger">*</span></label>
                                <select class="form-control" id="court_zone" name="court_zone">
                                    <option value="">All Zones</option>
                                    @foreach ($districts as $district)
                                        <?php if ($district->parent_id == 0) : ?>
                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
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
                                                <option value="{{ $district->id }}">{{ $district->name }}</option>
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
                                    class="form-control">
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">Registration date <span class="text-danger">*</span></label>
                                <input type="text" id="filiregistration_dateng_date" name="registration_date"
                                    class="form-control datetimepickerregdate" readonly="">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 col-sm-12 col-xs-12 form-group" style="display: none;">
                                <label for="fullname">CNR Number <span class="text-danger"></span></label>
                                <input type="text" id="cnr_number" name="cnr_number" class="form-control">
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Remarks <span class="text-danger"></span></label>
                                <textarea id="description" name="description" class="form-control"></textarea>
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
                                <input type="text" id="court_no" name="court_no" class="form-control">
                            </div>
                            <div class="col-md-4 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Court <span class="text-danger">*</span></label>
                                <select class="form-control" id="court_name" name="court_name"></select>
                            </div>
                            <!-- </div> -->

                            <!-- <div class="row"> -->
                            <div class="col-md-6 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Judge Name <span class="text-danger"></span></label>
                                <input type="text" id="judge_name" name="judge_name" class="form-control">
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12 form-group" style="display: none">
                                <label for="fullname">Remarks <span class="text-danger"></span></label>
                                <textarea id="remarks" name="remarks" class="form-control"></textarea>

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
                                <input type="text" value="" id="property_nature" name="property_nature"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="demand_number">Demand Number</label>
                                <input type="text" value="" id="demand_number" name="demand_number"
                                    class="form-control">
                            </div>

                            <div class="col-md-9 col-sm-12 col-xs-12 form-group">
                                <label for="property_number">Full Address / Location</label>
                                <input type="text" value="" id="property_full_address"
                                    name="property_full_address" class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_number">Property Number</label>
                                <input type="text" value="" id="property_number" name="property_number"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_size">Property Size</label>

                                <input type="text" value="" id="property_size" name="property_size"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_size_type">Property Size Type</label>

                                <select id="property_size_type" name="property_size_type" class="form-control">
                                    <option value="">Select Property Type</option>
                                    @foreach ($propertySizeTypes as $propertySizeType)
                                        <option value="{{ $propertySizeType->id }}">
                                            {{ $propertySizeType->property_size_name }}</option>
                                    @endforeach
                                </select>

                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="khasra_number">Khasra Number</label>
                                <input type="text" value="" id="khasra_number" name="khasra_number"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="khatuni_number">Khatuni Number</label>
                                <input type="text" value="" id="khatuni_number" name="khatuni_number"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="property_type">Property Type</label>

                                <select id="property_type" name="property_type" class="form-control">
                                    <option value="">Select Property Type</option>
                                    @foreach ($propertyTypes as $propertyType)
                                        <option value="{{ $propertyType->id }}">{{ $propertyType->property_type_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="taluka">Taluka</label>
                                <input type="text" value="" id="taluka" name="taluka"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="block_sector">Block / Sector</label>
                                <input type="text" value="" id="block_sector" name="block_sector"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="village">Village</label>
                                <input type="text" value="" id="village" name="village"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="district">District</label>
                                <input type="text" value="" id="district" name="district"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="city">City</label>
                                <input type="text" value="" id="city" name="city"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="province">Province</label>
                                <input type="text" value="" id="province" name="province"
                                    class="form-control">
                            </div>

                            <div class="col-md-3 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">Value Of Property</label>
                                <input type="text" value="" id="value_of_property" name="value_of_property"
                                    class="form-control">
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
                                <input type="text" id="police_station" name="police_station" class="form-control">
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">FIR Number <span class="text-danger"></span></label>
                                <input type="text" id="fir_number" name="fir_number" class="form-control">
                            </div>


                            <div class="col-md-6 col-sm-12 col-xs-12 form-group">
                                <label for="fullname">FIR Date <span class="text-danger"></span></label>
                                <input type="text" id="fir_date" name="fir_date"
                                    class="form-control datetimepickerregdate" readonly="">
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
                                        <option value="{{ $val->id }}">
                                            {{ $val->first_name . ' ' . $val->last_name }}
                                        </option>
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
