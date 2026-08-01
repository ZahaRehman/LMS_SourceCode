@extends('admin.layout.app')
@section('title', $is_court_order ? 'Court Orders' : 'Documents')
@section('content')

    <div class="">
        @component('component.modal_heading', [
            'page_title' => $is_court_order ? 'Court Orders' : 'Documents',
            'action' => route('documents.create'),
            'model_title' => 'Upload Documents',
            'modal_id' => '#uploaddocuments',
            'permission' => $adminHasPermition->can(['task_add']),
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

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <form method="get" id="filter_data_form">
                        <div class="row">
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Documents Types</label>
                                    @if (!empty($documentTypes) && count($documentTypes) > 0)

                                        <select class="form-control" id="document_type" name="document_type">
                                            <option value="">All Document Types</option>
                                            @foreach ($documentTypes as $documentType)
                                                <option value="{{ $documentType->id }}" <?php print isset($_GET['document_type']) && $documentType->id == $_GET['document_type'] ? 'selected="selected"' : ''; ?>>
                                                    {{ $documentType->name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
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
                                        placeholder="Nature of Property" value="<?php print isset($_GET['property_nature']) ? $_GET['property_nature'] : ''; ?>" />
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Nature of Case</label>
                                    <input type="text" class="form-control" id="case_nature" name="case_nature"
                                        placeholder="Nature of Case" value="<?php print isset($_GET['case_nature']) ? $_GET['case_nature'] : ''; ?>" />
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
                            @if ($is_court_order)
                                <div class="col-md-2 col-sm-2 col-xs-2">
                                    <div class="form-group">
                                        <label for="case_number">Present Stage</label>
                                        <select class="form-control" id="present_status" name="present_status">
                                            <option value="">All Stages</option>
                                            <option value="Implemented" <?php print isset($_GET['present_status']) && 'Implemented' == $_GET['present_status'] ? 'selected="selected"' : ''; ?>>Implemented</option>
                                            <option value="Not Implemented" <?php print isset($_GET['present_status']) && 'Not Implemented' == $_GET['present_status'] ? 'selected="selected"' : ''; ?>>Not Implemented</option>
                                            <option value="Pending" <?php print isset($_GET['present_status']) && 'Pending' == $_GET['present_status'] ? 'selected="selected"' : ''; ?>>Pending</option>
                                            <option value="Remand" <?php print isset($_GET['present_status']) && 'Remand' == $_GET['present_status'] ? 'selected="selected"' : ''; ?>>Remand</option>
                                            <option value="Decided" <?php print isset($_GET['present_status']) && 'Decided' == $_GET['present_status'] ? 'selected="selected"' : ''; ?>>Decided</option>
                                        </select>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-2 col-sm-2 col-xs-2">
                                    <div class="form-group">
                                        <label for="case_number">Stages Of Case</label>
                                        <select class="form-control" id="case_status" name="case_status">
                                            <option value="">All Stages</option>
                                            @foreach ($case_statuses as $case_statuses_row)
                                                <option value="{{ $case_statuses_row->id }}" <?php print isset($_GET['case_status']) && $case_statuses_row->id == $_GET['case_status'] ? 'selected="selected"' : ''; ?>>
                                                    {{ $case_statuses_row->case_status_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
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

                        <table id="clientDataTable" class="table {{ $is_court_order ? 'court-order-screen' : '' }}"
                            data-url="{{ $is_court_order ? route('document.list') . '?court_order=1' : route('document.list') }}">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Document Type</th>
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
                                    @if ($is_court_order)
                                        <th>Date Of Order</th>
                                    @endif
                                    <th>Case Age</th>
                                    @if (!$is_court_order)
                                        <th>Next Date</th>
                                    @endif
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
    <div id="load-modal"></div>
    <!-- Modal -->
    <div class="modal fade" id="imagesListingModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" style="width: 95vw;">
            <div class="modal-content">
                <div class="modal-body"></div>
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
    <!-- <link href="{{ asset('assets/js/dropzone/dropzone.css') }}" rel="preload" as="style"> -->
    <!-- <script src="{{ asset('assets/js/dropzone/dropzone.js') }}"></script> -->
    <link href="{{ asset('assets/js/fine-uploader/fine-uploader-gallery.min.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/fine-uploader/fine-uploader.js') }}"></script>
    <script src="{{ asset('assets/js/document/document-datatable.js') }}?t=<?php print time(); ?>"></script>
    @if ($screen_type == 'documents')
        <script type="text/javascript">
            var obj = jQuery('.title_right .top_search a').clone();
            jQuery('.title_right .top_search a').after(obj);
            obj.html('<i class="fa fa-plus"></i> Document Upload');
            obj.attr('data-url', obj.data('url') + '?bulk=1');
            obj.data('url', obj.data('url') + '?bulk=1');
            jQuery('.title_right .top_search a:first').remove()
        </script>
    @elseif($screen_type == 'court_order')
        <script type="text/javascript">
            var obj = jQuery('.title_right .top_search a').clone();
            jQuery('.title_right .top_search a').after(obj);
            obj.html('<i class="fa fa-plus"></i> Document Upload');
            obj.attr('data-url', obj.data('url') + '?bulk=1&court_order=1');
            obj.data('url', obj.data('url') + '?bulk=1&court_order=1');
            jQuery('.title_right .top_search a:first').remove()
        </script>
    @endif;
    <script type="text/javascript">
        function view_documents(obj) {
            // displaying loading msg
            jQuery('#imagesListingModal .modal-body').html('Loading contents...');
            var id = jQuery(obj).data('id');

            // ajax request
            jQuery.ajax({
                url: "{{ route('document.list-images') }}",
                data: {
                    id: id
                },
                "dataType": "JSON",
                success: function(response) {
                    // preparing images
                    var html = "",
                        imagesHTML = "",
                        firstHTML = "",
                        row;

                    // loop to all the data
                    for (var i in response.data) {
                        // get the row
                        row = response.data[i];

                        // preparing html
                        if (row.mediaType == "pdf") {
                            if (i == 0) {
                                firstHTML = '<embed src="' + row.imageURL + '" />';
                            }
                            imagesHTML += '<a href="javascript:void(0);" data-type="pdf" data-src="' + row
                                .imageURL +
                                '" onclick="viewDocumentItem(this);" class="item-container item-container-pdf">PDF</a>';
                        }
                        // for all others
                        else {
                            if (i == 0) {
                                firstHTML = '<img src="' + row.imageURL + '" />';
                            }

                            imagesHTML += '<a href="javascript:void(0);" data-type="image" data-src="' + row
                                .imageURL +
                                '" onclick="viewDocumentItem(this);"><img class="item-container item-container-img" src="' +
                                row.imageURL + '" /></a>';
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
                        firstHTML +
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

        // on get details button click
        jQuery(document).on('click', '#get_details', function(e) {
            // disable prevent default
            e.preventDefault();

            // getting case number
            var case_number = jQuery('.modal #case_number').val();

            // ajax request
            jQuery.ajax({
                url: "{{ route('case-detail-json') }}",
                data: {
                    case_number: case_number
                },
                "dataType": "JSON",
                // on success
                success: function(response) {
                    // on success
                    if (response.success) {
                        // preparing details
                        jQuery('.modal #zone').val(response.data.court_zone);
                        jQuery('.modal #district').val(response.data.court_district);
                        jQuery('.modal #court_type').val(response.data.court_zone);
                        jQuery('.modal #section').val(response.data.court_zone);
                        jQuery('.modal #property_nature').val(response.data.property_nature);
                        jQuery('.modal #case_nature').val(response.data.case_nature);
                        jQuery('.modal #document_date').val(response.data.filing_date);
                        jQuery('.modal #case_title').val(response.data.case_title);
                        jQuery('.modal #property_address').val(response.data.property_full_address);
                        jQuery('.modal #case_status').val(response.data.case_status);
                    }
                    // on error
                    else {
                        alert(response.errorMsg);
                    }
                },
                // on error
                error: function() {
                    alert('something went wrong while processing your request');
                }
            });
        });
    </script>
@endpush
