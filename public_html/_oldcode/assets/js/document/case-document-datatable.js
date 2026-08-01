"use strict";

var token = $('#token-value').val();
var case_ids = $('#case_ids').val();
var documents_case_url = $('#documents_case_url').val();

var DatatableRemoteAjaxDemo = function() {

    var lsitDataInTable = function() {
        var t;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        t = $('#case_transfer_list').DataTable({
            "processing": true,
            "serverSide": true,
            "oLanguage": { sProcessing: "<div class='loader-container'><div id='loader'></div></div>" },
            "order": [
                [0, "desc"]
            ],
            "ajax": {
                "url": documents_case_url,
                "dataType": "json",
                "type": "POST",
                "data": { _token: token, case_id: case_ids }
            },
            "columns": [{
                    "data": "id"
                },

                {
                    "data": "client"

                },
                {
                    "data": "case",
                    "orderable": false,
                },
                {
                    "data": "document_name"
                },
                {
                    "data": "action",
                    "orderable": false,
                }
            ]

        })

    }

    //== Public Functions
    return {
        // public functions
        init: function() {
            lsitDataInTable();
        }
    };
}();
jQuery(document).ready(function() {
    DatatableRemoteAjaxDemo.init()
});


function showRemark(bussinessOnDate, remarks) {

    $('.modal-body').html(remarks);

    $('#remarkModal').modal('show'); // show bootstrap modal

    $('.modal-title').text('Remark of Business on Date : ' + bussinessOnDate); // Set Title to Bootstrap modal title
}