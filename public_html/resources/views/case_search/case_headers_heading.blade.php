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
                    <form method="get" action="{{url('case-search')}}">

                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">Case No: <span class="text-danger"></span></label>
                            <input type="text" class="form-control" name="case_no" id="case_no">
                        </div>

                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">Case Year: <span class="text-danger"></span></label>
                            <input type="text" class="form-control" name="case_year" id="case_year">
                        </div>

                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">From Next Date: <span class="text-danger"></span></label>
                            <input type="text" class="form-control dateFrom" name="date_from" id="date_from" readonly="">
                        </div>
                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <label for="fullname">To Next Date: <span class="text-danger"></span></label>
                            <input type="text" class="form-control dateTo" name="date_to" id="date_to" readonly="">
                        </div>
                        <div class="col-md-2 col-sm-12 col-xs-12 form-group">
                            <div class="case-margin-top-23"></div>
                            <a href="#" class="btn btn-danger" id="clear">Clear</a>
                            <button type="submit" id="search" class="btn btn-success"><i class="fa fa-search"></i> Search
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>
</div>