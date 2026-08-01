<div class="modal fade" id="uploaddocuments" role="dialog" aria-labelledby="addcategory" aria-hidden="true">

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="myModalLabel2">Upload Documents</h4>
            </div>

            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="row">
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
                    </div>

                    <div class="row">
                        @foreach($documentTypes as $documentType)
                        <div class="col-md-3 col-sm-3 col-xs-3">
                            <div class="form-group">
                                <label>{{ $documentType->name}}</label>
                                <input type="file" class="form-control" name="documents[{{ $documentType->id}}][]" multiple />
                            </div>
                        </div>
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

<input type="hidden" name="token-value" id="token-value" value="{{csrf_token()}}">