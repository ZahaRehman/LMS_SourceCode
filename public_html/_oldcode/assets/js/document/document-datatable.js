"use strict";


var token = $('#token-value').val();
var document_type = $('#document_type').val();
var zone = $('#zone').val();
var district = $('#district').val();
var court_type = $('#court_type').val();
var case_number = $('#case_number').val();
var document_date = $('#document_date').val();
var case_title = $('#case_title').val();
var property_address = $('#property_address').val();
var DatatableRemoteAjaxDemo = function () {

    var lsitDataInTable = function () {
        var t;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        t = $('#clientDataTable').DataTable({
            "processing": true,
            "serverSide": true,
            "stateSave": true,
            "lengthMenu": [10, 25, 50],
            "responsive": true,
            "oLanguage": { sProcessing: "<div class='loader-container'><div id='loader'></div></div>" },
            "width": 200,
            // "iDisplayLength": 2,
            "ajax": {
                "url": $('#clientDataTable').attr('data-url'),
                "dataType": "json",
                "type": "POST",
                "data": {
                    _token: token,
                    document_type: document_type,
                    zone: zone,
                    district: district,
                    court_type: court_type,
                    case_number: case_number,
                    document_date: document_date,
                    case_title: case_title,
                    property_address: property_address
                }
                // "data": function(d) {
                //     return $.extend({}, d, {});
                // }
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                "data": "id",
                "orderable": false,
            },
            {
                "data": "case_number",
                "orderable": false,

            },
            {
                "data": "court_name",
                "orderable": false,

            },
            {
                "data": "document_type",
                "orderable": false,
            },
            {
                "data": "district",
                "orderable": false,
            },
            {
                "data": "title",
                "orderable": false,
            },
            {
                "data": "date_of_filing",
                "orderable": false,
            },
            {
                "data": "date_of_order",
                "orderable": false,
            },
            {
                "data": "copy_of_order",
                "orderable": false,
            }
            ]
        })

    }

    //== Public Functions
    return {
        // public functions
        init: function () {
            lsitDataInTable();
        }
    };
}();
jQuery(document).ready(function () {
    DatatableRemoteAjaxDemo.init()
});