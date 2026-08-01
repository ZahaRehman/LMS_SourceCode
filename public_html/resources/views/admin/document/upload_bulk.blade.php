<div class="modal fade" id="uploaddocuments" role="dialog" aria-labelledby="addcategory" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Upload Documents</h4>
            </div>

            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    @csrf()
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label for="case_number">Case Number</label>
                                <input type="text" class="form-control" id="case_number" name="case_number"
                                    placeholder="Case Number">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-4">
                            <div class="form-group">
                                <label for="case_number" style="display: block;">&nbsp;</label>
                                <input type="submit" name="get_details" id="get_details" value="Get Case Details"
                                    class="btn btn-primary" />
                            </div>
                        </div>
                        @if ($is_court_order)
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="date_of_order">Date Of Order</label>
                                    <input type="date" class="form-control" id="date_of_order" name="date_of_order"
                                        placeholder="Date Of Order">
                                </div>
                            </div>
                        @endif
                        @if ($is_court_order)
                            <div class="col-md-2 col-sm-2 col-xs-2">
                                <div class="form-group">
                                    <label for="case_number">Present Status</label>
                                    <select class="form-control" id="present_status" name="present_status">
                                        <option value="Implemented">Implemented</option>
                                        <option value="Not Implemented">Not Implemented</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Remand">Remand</option>
                                        <option value="Decided">Decided</option>
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="zone">Zone</label>
                                @if (!empty($districts) && count($districts) > 0)

                                    <select class="form-control" id="zone" name="zone" disabled>
                                        <option value="">All Zones</option>
                                        @foreach ($districts as $district)
                                            <?php if ($district->parent_id == 0) : ?>
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                            <?php endif; ?>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="district">District</label>
                                @if (!empty($districts) && count($districts) > 0)

                                    <select class="form-control" id="district" name="district" disabled>
                                        <option value="">All Districts</option>
                                        @foreach ($districts as $district)
                                            <?php if ($district->parent_id > 0) : ?>
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                            <?php endif; ?>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="court_type">Court Type</label>
                                @if (!empty($court_types) && count($court_types) > 0)
                                    <select class="form-control" id="court_type" name="court_type" disabled>
                                        <option value="">Select Court Type</option>
                                        @foreach ($court_types as $court_type)
                                            <option value="{{ $court_type->id }}">{{ $court_type->court_type_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Section</label>
                                <select class="form-control" id="section" name="section" disabled>
                                    <option value="">All Sections</option>
                                    @foreach ($case_types as $case_types_row)
                                        <option value="{{ $case_types_row->id }}">
                                            {{ $case_types_row->case_type_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Nature of Property</label>
                                <input type="text" class="form-control" id="property_nature" name="property_nature"
                                    placeholder="Nature of Property" disabled />
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Nature of Case</label>
                                <input type="text" class="form-control" id="case_nature" name="case_nature"
                                    placeholder="Nature of Case" disabled />
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="document_date">Date</label>
                                <input type="date" class="form-control" id="document_date" name="document_date"
                                    placeholder="Order Date" disabled>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_title">Title</label>
                                <input type="text" class="form-control" id="case_title" name="case_title"
                                    placeholder="Title" disabled>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="property_address">Property Address</label>
                                <input type="text" class="form-control" id="property_address"
                                    name="property_address" placeholder="Property Address" disabled>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <div class="form-group">
                                <label for="case_number">Stages Of Cases</label>
                                <select class="form-control" id="case_status" name="case_status" disabled>
                                    <option value="">All Stages</option>
                                    @foreach ($case_statuses as $case_statuses_row)
                                        <option value="{{ $case_statuses_row->id }}" <?php print isset($_GET['case_status']) && $case_statuses_row->id == $_GET['case_status'] ? 'selected="selected"' : ''; ?>>
                                            {{ $case_statuses_row->case_status_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr />

                    <div class="row">
                        @foreach ($documentTypes as $documentType)
                            @if ($is_court_order)
                                @if ($documentType->id == 10)
                                    <div class="col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group">
                                            <label>{{ $documentType->name }}</label>
                                            <input type="file" class="form-control"
                                                name="documents[{{ $documentType->id }}][]" multiple />
                                        </div>
                                    </div>
                                @endif
                            @else
                                @if ($documentType->id != 10)
                                    <div class="col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group">
                                            <label>{{ $documentType->name }}</label>
                                            <input type="file" class="form-control"
                                                name="documents[{{ $documentType->id }}][]" multiple />
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <input type="submit" name="submit" value="submit" class="btn btn-primary" />
                        </div>
                    </div>
                    <div id="form-errors"></div>
                </form>
            </div>
        </div>
    </div>
</div>

<input type="hidden" name="token-value" id="token-value" value="{{ csrf_token() }}">
