@extends('admin.layout.app')
@section('title','Court Orders')
@section('content')

<div class="">
    @component('component.modal_heading' , [
    'page_title' => 'Court Orders',
    'action' => route('court-orders.create') ,
    'model_title'=>'Court Orders',
    'modal_id'=>'#uploadcourtorders',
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
    <?php /*
    @include('admin.court_types_view')
    */ ?>

    <div class="row" style="display: none;">
        @if(!empty($court_types) && count($court_types)>0)
        @foreach($court_types as $court_type)
        <div class="col-md-3 col-sm-3 col-xs-3" style="margin-bottom: 4px;">
            <div class="bg-primary stats-box">
                <span>{{ $court_type->court_type_name}}</span>
                <b><?php print(isset($documentsStats[$court_type->id]) ? $documentsStats[$court_type->id] : 0); ?></b>
            </div>
        </div>
        @endforeach
        @endif
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <form method="get">
                    <div class="row">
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

                    <table id="clientDataTable" class="table" data-url="{{ route('court_orders.list') }}">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Case Number</th>
                                <th>Court Name</th>
                                <th>District</th>
                                <th>Title</th>
                                <th>Section</th>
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
<!-- Modal -->
<div class="modal fade" id="imagesListingModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document" style="width: 95vw;">
        <div class="modal-content">
            <!-- <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Modal title</h4>
            </div> -->
            <div class="modal-body">
                ...
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div> -->
        </div>
    </div>
</div>
<style>
    #imagesListingModal .big-image-container {
        margin-bottom: 8px;
    }

    #imagesListingModal .big-image-container .big-image-container-contents {
        text-align: center;
    }

    #imagesListingModal .big-image-container .big-image-container-contents iframe,
    #imagesListingModal .big-image-container .big-image-container-contents embed,
    #imagesListingModal .big-image-container .big-image-container-contents img {
        min-height: 65vh;
        max-height: 65vh;
    }

    #imagesListingModal .big-image-container .big-image-container-contents iframe,
    #imagesListingModal .big-image-container .big-image-container-contents embed {
        width: 100%;
    }

    #imagesListingModal .big-image-container .btn-containers,
    #imagesListingModal .image-list-container {
        text-align: center;
    }

    #imagesListingModal .item-container {
        width: 80px;
        height: 80px;
        /* float: left; */
        border: 1px solid #cccccc;
        padding: 2px;
        margin: 0px 3px 4px 0;
        border-radius: 4px;
    }

    #imagesListingModal .item-container-pdf {
        padding-top: 22px;
        font-weight: bold;
        font-size: 16pt;
        display: inline-block;
    }

    /* #imagesListingModal .item-container-img {} */
</style>
@endsection
@push('js')
<link href="{{asset('assets/js/fine-uploader/fine-uploader-gallery.min.css')}}" rel="stylesheet">
<script src="{{asset('assets/js/fine-uploader/fine-uploader.js')}}"></script>
<script src="{{asset('assets/js/court_orders/court_orders-datatable.js')}}?t=<?php print time(); ?>"></script>

<script type="text/javascript">
    function view_documents(obj) {
        // displaying loading msg
        jQuery('#imagesListingModal .modal-body').html('Loading contents...');
        var id = jQuery(obj).data('id');

        // ajax request
        jQuery.ajax({
            url: "{{route('court_orders.list-images')}}",
            data:{id: id},
            "dataType": "JSON",
            success: function(response) {
                // preparing images
                var html = "",
                    imagesHTML = "",
                    firstHTML="",
                    row;

                // loop to all the data
                for (var i in response.data) {
                    // get the row
                    row = response.data[i];

                    // preparing html
                    if (row.mediaType == "pdf") {
                        if(i==0) {
                            firstHTML='<embed src="' + row.imageURL + '" />';
                        }
                        imagesHTML += '<a href="javascript:void(0);" data-type="pdf" data-src="' + row.imageURL + '" onclick="viewDocumentItem(this);" class="item-container item-container-pdf">PDF</a>';
                    }
                    // for all others
                    else {
                        if(i==0) {
                            firstHTML='<img src="' + row.imageURL + '" />';
                        }

                        imagesHTML += '<a href="javascript:void(0);" data-type="image" data-src="' + row.imageURL + '" onclick="viewDocumentItem(this);"><img class="item-container item-container-img" src="' + row.imageURL + '" /></a>';
                    }
                }

                // preparing html
                html += "" +
                    '<div class="big-image-container">' +
                    '    <div class="btn-containers">' +
                    // '        <a href="javascript:void(0);" class="btn btn-primary btn-xs">previous</a>' +
                    // '        <a href="javascript:void(0);" class="btn btn-primary btn-xs">next</a>' +
                    '        <a href="javascript:void(0);" class="btn btn-warning btn-xs" data-dismiss="modal" aria-label="Close">close</a>' +
                    '    </div>' +
                    '    <div class="big-image-container-contents">' +
                        firstHTML+
                    '    </div>' +
                    '</div>' +
                    '<div class="image-list-container">' +
                    '    ' + imagesHTML +
                    '    <div style="clear: both"></div>' +
                    '</div>';

                // updating html
                jQuery('#imagesListingModal .modal-body').html(html);

                // disply the modal
                jQuery('#imagesListingModal').modal('show');
            }
        });

        // prevent default click behaviuor
        return false;
    }

    function viewDocumentItem(obj) {
        // object
        obj = jQuery(obj);
        var type = obj.data('type');
        var src = obj.data('src');

        // view pdf
        if (type == "pdf") {
            jQuery('#imagesListingModal .big-image-container-contents').html('<embed src="' + src + '" />');
        }

        // view image
        else if (type == "image") {
            jQuery('#imagesListingModal .big-image-container-contents').html('<img src="' + src + '" />');
        }
    }
</script>
@endpush