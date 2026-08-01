<div class="modal fade" id="uploaddocuments" role="dialog" aria-labelledby="addcategory" aria-hidden="true">

    <script type="text/template" id="qq-template-gallery">
        <div class="qq-uploader-selector qq-uploader qq-gallery" qq-drop-area-text="Drop files here">
            <div class="qq-total-progress-bar-container-selector qq-total-progress-bar-container">
                <div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" class="qq-total-progress-bar-selector qq-progress-bar qq-total-progress-bar"></div>
            </div>
            <div class="qq-upload-drop-area-selector qq-upload-drop-area" qq-hide-dropzone>
                <span class="qq-upload-drop-area-text-selector"></span>
            </div>
            <div class="buttons">
                <div class="qq-upload-button-selector qq-upload-button" style="margin-right: 15px;">
                    <div>Select files</div>
                </div>
                <button type="button" id="trigger-upload" class="qq-upload-button-selector  qq-upload-button">
                    <i class="icon-upload icon-white"></i> Upload
                </button>
            </div>
            <span class="qq-drop-processing-selector qq-drop-processing">
                <span>Processing dropped files...</span>
                <span class="qq-drop-processing-spinner-selector qq-drop-processing-spinner"></span>
            </span>
            <ul class="qq-upload-list-selector qq-upload-list" role="region" aria-live="polite" aria-relevant="additions removals">
                <li>
                    <span role="status" class="qq-upload-status-text-selector qq-upload-status-text"></span>
                    <div class="qq-progress-bar-container-selector qq-progress-bar-container">
                        <div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" class="qq-progress-bar-selector qq-progress-bar"></div>
                    </div>
                    <span class="qq-upload-spinner-selector qq-upload-spinner"></span>
                    <div class="qq-thumbnail-wrapper">
                        <img class="qq-thumbnail-selector" qq-max-size="120" qq-server-scale>
                    </div>
                    <button type="button" class="qq-upload-cancel-selector qq-upload-cancel">X</button>
                    <button type="button" class="qq-upload-retry-selector qq-upload-retry">
                        <span class="qq-btn qq-retry-icon" aria-label="Retry"></span>
                        Retry
                    </button>

                    <div class="qq-file-info">
                        <div class="qq-file-name">
                            <span class="qq-upload-file-selector qq-upload-file"></span>
                            <span class="qq-edit-filename-icon-selector qq-edit-filename-icon" aria-label="Edit filename"></span>
                        </div>
                        <input class="qq-edit-filename-selector qq-edit-filename" tabindex="0" type="text">
                        <span class="qq-upload-size-selector qq-upload-size"></span>
                        <button type="button" class="qq-btn qq-upload-delete-selector qq-upload-delete">
                            <span class="qq-btn qq-delete-icon" aria-label="Delete"></span>
                        </button>
                        <button type="button" class="qq-btn qq-upload-pause-selector qq-upload-pause">
                            <span class="qq-btn qq-pause-icon" aria-label="Pause"></span>
                        </button>
                        <button type="button" class="qq-btn qq-upload-continue-selector qq-upload-continue">
                            <span class="qq-btn qq-continue-icon" aria-label="Continue"></span>
                        </button>
                    </div>
                </li>
            </ul>

            <dialog class="qq-alert-dialog-selector">
                <div class="qq-dialog-message-selector"></div>
                <div class="qq-dialog-buttons">
                    <button type="button" class="qq-cancel-button-selector">Close</button>
                </div>
            </dialog>

            <dialog class="qq-confirm-dialog-selector">
                <div class="qq-dialog-message-selector"></div>
                <div class="qq-dialog-buttons">
                    <button type="button" class="qq-cancel-button-selector">No</button>
                    <button type="button" class="qq-ok-button-selector">Yes</button>
                </div>
            </dialog>

            <dialog class="qq-prompt-dialog-selector">
                <div class="qq-dialog-message-selector"></div>
                <input type="text">
                <div class="qq-dialog-buttons">
                    <button type="button" class="qq-cancel-button-selector">Cancel</button>
                    <button type="button" class="qq-ok-button-selector">Ok</button>
                </div>
            </dialog>
        </div>
    </script>

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Upload Documents</h4>
            </div>

            <div class="modal-body">

                <div class="row">
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="document_type">Document Type</label>
                            @if(!empty($districts) && count($districts)>0)

                            <select class="form-control" id="document_type" name="document_type">
                                <option value="">All Document Types</option>
                                @foreach($documentTypes as $documentType)
                                <option value="{{ $documentType->id}}">{{ $documentType->name}}</option>
                                @endforeach
                            </select>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="zone">Zone</label>
                            @if(!empty($districts) && count($districts)>0)

                            <select class="form-control" id="zone" name="zone">
                                <option value="">All Zones</option>
                                @foreach($districts as $district)
                                <?php if ($district->parent_id == 0) : ?>
                                    <option value="{{ $district->id}}">{{ $district->name}}</option>
                                <?php endif; ?>
                                @endforeach
                            </select>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="district">District</label>
                            @if(!empty($districts) && count($districts)>0)

                            <select class="form-control" id="district" name="district">
                                <option value="">All Districts</option>
                                @foreach($districts as $district)
                                <?php if ($district->parent_id > 0) : ?>
                                    <option value="{{ $district->id}}">{{ $district->name}}</option>
                                <?php endif; ?>
                                @endforeach
                            </select>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="court_type">Court Type</label>
                            @if(!empty($court_types) && count($court_types)>0)
                            <select class="form-control" id="court_type" name="court_type">
                                <option value="">Select Court Type</option>
                                @foreach($court_types as $court_type)
                                <option value="{{ $court_type->id}}">{{ $court_type->court_type_name}}</option>
                                @endforeach
                            </select>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="case_number">Section</label>
                            <select class="form-control" id="section" name="section">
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
                            <input type="text" class="form-control" id="case_number" name="case_number" placeholder="Case Number">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="case_number">Nature of Property</label>
                            <select class="form-control" id="section" name="section">
                                <option value="Urban">Urban</option>
                                <option value="Agriculture">Agriculture</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="case_number">Nature of Case</label>
                            <select class="form-control" id="section" name="section">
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
                            <label for="document_date">Date</label>
                            <input type="date" class="form-control" id="document_date" name="document_date" placeholder="Order Date">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="case_title">Title</label>
                            <input type="text" class="form-control" id="case_title" name="case_title" placeholder="Title">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="property_address">Property Address</label>
                            <input type="text" class="form-control" id="property_address" name="property_address" placeholder="Property Address">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="case_number">Present Status</label>
                            <select class="form-control" id="section" name="section">
                                <option value="Implemented">Implemented</option>
                                <option value="Pending">Pending</option>
                                <option value="Remand">Remand</option>
                                <option value="Decided">Decided</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-2">
                        <div class="form-group">
                            <label for="case_number">Stay Order</label>
                            <select class="form-control" id="stay_order" name="stay_order">
                                <option value="Implemented">Yes</option>
                                <option value="Pending">No</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="fine-uploader-gallery"></div>

                <div id="form-errors"></div>
            </div>

        </div>
    </div>
</div>

<input type="hidden" name="token-value" id="token-value" value="{{csrf_token()}}">

<input type="hidden" name="document_upload_url" id="document_upload_url" value="{{ route('document.upload') }}">

<script src="{{asset('assets/js/document/document-upload.js')}}"></script>