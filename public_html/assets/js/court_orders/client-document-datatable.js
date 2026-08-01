"use strict";

var token = $('#token-value').val();
var advo_client_id = $('#advo_client_id').val();
// alert(token);
var DatatableRemoteAjaxDemo = function() {

    var lsitDataInTable = function() {
        var t;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        t = $('#clientAccountlistDatatable').DataTable({
            "processing": true,
            "serverSide": true,
            "stateSave": true,
            "lengthMenu": [10, 25, 50],
            "responsive": true,
            "oLanguage": { sProcessing: "<div class='loader-container'><div id='loader'></div></div>" },
            "width": 200,
            // "iDisplayLength": 2,
            "ajax": {
                "url": $('#clientAccountlistDatatable').attr('data-url'),
                "dataType": "json",
                "type": "POST",
                "data": {
                    _token: token,
                    advocate_client_id: advo_client_id
                }

            },
            "order": [
                [0, "desc"]
            ],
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
        });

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