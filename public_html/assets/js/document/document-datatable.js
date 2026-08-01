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
var formData;
var DatatableRemoteAjaxDemo = function () {

    var lsitDataInTable = function () {
        var t;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var requestData = { '_token': token, 'case_listing': 'running' };
        formData = jQuery('#filter_data_form').serializeArray();
        for (var i in formData) {
            requestData[formData[i].name] = formData[i].value
        }

        var tableOptions = {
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
                "data": requestData,
                // "data": {
                //     _token: token,
                //     document_type: document_type,
                //     zone: zone,
                //     district: district,
                //     court_type: court_type,
                //     case_number: case_number,
                //     document_date: document_date,
                //     case_title: case_title,
                //     property_address: property_address
                // }
            },
            "order": [
                [0, "desc"]
            ],

            "columns": [
                { "data": "id" },
                { "data": "document_type" },
                { "data": "case_number" },
                { "data": "case_title" },
                { "data": "court" },
                { "data": "nature_of_case" },
                { "data": "nature_of_property" },
                { "data": "value_of_property" },
                { "data": "location" },
                { "data": "zone" },
                { "data": "district" },
                { "data": "filling_date", width: '10%' },
                { "data": "case_age", width: '10%' },
                { "data": "next_date", width: '10%' },
                { "data": "status", width: '9%' },
                { "data": "options", width: '9%' }
            ]
        }

        // court order screen
        if (jQuery('.court-order-screen').is('*')) {
            tableOptions['columns'] = [
                { "data": "id" },
                { "data": "document_type" },
                { "data": "case_number" },
                { "data": "case_title" },
                { "data": "court" },
                { "data": "nature_of_case" },
                { "data": "nature_of_property" },
                { "data": "value_of_property" },
                { "data": "location" },
                { "data": "zone" },
                { "data": "district" },
                { "data": "filling_date", width: '10%' },
                { "data": "date_of_order", width: '10%' },
                { "data": "case_age", width: '10%' },
                { "data": "status", width: '9%' },
                { "data": "options", width: '9%' }
            ];
        }

        t = $('#clientDataTable').DataTable(tableOptions);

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