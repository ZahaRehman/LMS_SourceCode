@extends('admin.layout.app')
@section('title','Documents')
@section('content')

<div class="">
    @component('component.modal_heading' , [
    'page_title' => 'Documents',
    'action' => route('documents.create') ,
    'model_title'=>'Upload Documents',
    'modal_id'=>'#uploaddocuments',
    'permission' => $adminHasPermition->can(['task_add'])
    ])
    @endcomponent
    <style>
        #clientDataTable_wrapper .row:first-child {
            display: none;
        }

        .stats-box {
            /* min-height: 80px; */
            border-radius: 4px;
            text-align: center;
            padding: 44px 0;
        }

        .stats-box span {
            display: block;
            font-size: 10pt;
            text-transform: uppercase;
            font-weight: bold;
            padding-top: 8px;
        }

        .stats-box b {
            display: block;
            font-size: 16pt;
        }
    </style>

    <div class="clearfix"></div>

    <div class="row" style="display: none;">
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>1. INDEX</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>4. PETITIONER DOCS</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>7. REVENUE RECORD</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>2. SUMMARY</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>5. RESPONDENTS DOC</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>8. RELEVENT LAWS</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>3. INTERIM ORDER</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>6. NEW RESPONDENTSDOCS</span>
            </div>
        </div>
        <div class="col-md-4 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>9. PREVIOUS ORDER/JUDGMENT</span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <form method="get">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Documents Types</label>
                                @if(!empty($documentTypes) && count($documentTypes)>0)

                                <select class="form-control" id="document_type" name="document_type">
                                    <option value="">All Document Types</option>
                                    @foreach($documentTypes as $documentType)
                                    <option value="{{ $documentType->id}}" <?php print(isset($_GET['document_type']) && $documentType->id == $_GET['document_type'] ? 'selected="selected"' : ''); ?>>{{ $documentType->name}}</option>
                                    @endforeach
                                </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Zone</label>
                                @if(!empty($districts) && count($districts)>0)

                                <select class="form-control" id="zone" name="zone">
                                    <option value="">All Zones</option>
                                    @foreach($districts as $district)
                                    <?php if ($district->parent_id == 0) : ?>
                                        <option value="{{ $district->id}}" <?php print(isset($_GET['zone']) && $district->id == $_GET['zone'] ? 'selected="selected"' : ''); ?>>{{ $district->name}}</option>
                                    <?php endif; ?>
                                    @endforeach
                                </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">District</label>
                                @if(!empty($districts) && count($districts)>0)

                                <select class="form-control" id="district" name="district">
                                    <option value="">All Districts</option>
                                    @foreach($districts as $district)
                                    <?php if ($district->parent_id > 0) : ?>
                                        <option value="{{ $district->id}}" <?php print(isset($_GET['district']) && $district->id == $_GET['district'] ? 'selected="selected"' : ''); ?>>{{ $district->name}}</option>
                                    <?php endif; ?>
                                    @endforeach
                                </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Court Type</label>
                                @if(!empty($court_types) && count($court_types)>0)

                                <select class="form-control" id="court_type" name="court_type">
                                    <option value="">Select court type</option>
                                    @foreach($court_types as $court_type)
                                    <option value="{{ $court_type->id}}" <?php print(isset($_GET['court_type']) && $court_type->id == $_GET['court_type'] ? 'selected="selected"' : ''); ?>>{{ $court_type->court_type_name}}</option>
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
                                    <option value="section 8 & 10">section 8 & 10</option>
                                    <option value="section 16">section 16</option>
                                    <option value="section 17">section 17</option>
                                    <option value="section 23">section 23</option>
                                    <option value="section others">section others</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Case Number</label>
                                <input type="text" class="form-control" id="case_number" name="case_number" placeholder="Case Number" value="<?php print(isset($_GET['case_number']) ? $_GET['case_number'] : ''); ?>" />
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Nature of Property</label>
                                <select class="form-control" id="section" name="section">
                                    <option value="">All Nature Of Property</option>
                                    <option value="Urban">Urban</option>
                                    <option value="Agriculture">Agriculture</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Nature of Case</label>
                                <select class="form-control" id="section" name="section">
                                    <option value="">All Nature Of Case</option>
                                    <option value="Tenancy">Tenancy</option>
                                    <option value="Rent">Rent</option>
                                    <option value="AJK">AJK</option>
                                    <option value="Lease">Lease</option>
                                    <option value="Sale">Sale</option>
                                    <option value="status">status</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Date</label>
                                <input type="date" class="form-control" id="document_date" name="document_date" placeholder="Court Order Date" value="<?php print(isset($_GET['document_date']) ? $_GET['document_date'] : ''); ?>" />
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Title</label>
                                <input type="text" class="form-control" id="case_title" name="case_title" placeholder="Title" value="<?php print(isset($_GET['case_title']) ? $_GET['case_title'] : ''); ?>" />
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Property Address</label>
                                <input type="text" class="form-control" id="property_address" name="property_address" placeholder="Property Address" value="<?php print(isset($_GET['property_address']) ? $_GET['property_address'] : ''); ?>" />
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Present Status</label>
                                <select class="form-control" id="section" name="section">
                                    <option value="">All Status</option>
                                    <option value="Implemented">Implemented</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Remand">Remand</option>
                                    <option value="Decided">Decided</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number" style="display: block;">&nbsp</label>
                                <input type="submit" class="btn btn-primary btn-block" id="search_submit" name="search_submit" placeholder="Search" />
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

                    <table id="clientDataTable" class="table" data-url="{{ route('document.list') }}">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Case Number</th>
                                <th>Court Name</th>
                                <th>Type</th>
                                <th>District</th>
                                <th>Title</th>
                                <th>Date Of Filling</th>
                                <th>Date Of Order</th>
                                <th width="15%">Copy Of Order</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="load-modal"></div>
@endsection
@push('js')
<!-- <link href="{{asset('assets/js/dropzone/dropzone.css')}}" rel="preload" as="style"> -->
<!-- <script src="{{asset('assets/js/dropzone/dropzone.js')}}"></script> -->
<link href="{{asset('assets/js/fine-uploader/fine-uploader-gallery.min.css')}}" rel="stylesheet">
<script src="{{asset('assets/js/fine-uploader/fine-uploader.js')}}"></script>
<script src="{{asset('assets/js/document/document-datatable.js')}}?t=<?php print time(); ?>"></script>
<script type="text/javascript">
    var obj = jQuery('.title_right .top_search a').clone();
    jQuery('.title_right .top_search a').after(obj);
    obj.html('<i class="fa fa-plus"></i> Bulk Document Upload');
    obj.attr('data-url', obj.data('url') + '?bulk=1');
    obj.data('url', obj.data('url') + '?bulk=1');
</script>
@endpush