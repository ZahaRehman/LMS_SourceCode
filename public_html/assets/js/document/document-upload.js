(function($) {
    // select 2
    $('#court_cases').select2({
        placeholder: 'Select Case'
    });

    // uploading documents
    var document_upload_url = $('#document_upload_url').val();
    var galleryUploader = new qq.FineUploader({
        element: document.getElementById("fine-uploader-gallery"),
        template: 'qq-template-gallery',
        request: {
            endpoint: document_upload_url
                // endpoint: 'http://localhost/test.php'
        },
        thumbnails: {
            placeholders: {
                // waitingPath: '/source/placeholders/waiting-generic.png',
                // notAvailablePath: '/source/placeholders/not_available-generic.png'
            }
        },
        autoUpload: false,
        validation: {
            allowedExtensions: ['jpeg', 'jpg', 'gif', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'ppts', 'pptx', 'txt', 'csv']
        },
        callbacks: {
            onSubmit: function(id, fileName) {
                var params = {
                    documentType: jQuery('#uploaddocuments #document_type').val(),
                    zone: jQuery('#uploaddocuments #zone').val(),
                    district: jQuery('#uploaddocuments #district').val(),
                    court_type: jQuery('#uploaddocuments #court_type').val(),
                    case_number: jQuery('#uploaddocuments #case_number').val(),
                    document_date: jQuery('#uploaddocuments #document_date').val(),
                    case_title: jQuery('#uploaddocuments #case_title').val(),
                    property_address: jQuery('#uploaddocuments #property_address').val()
                    // caseID: jQuery('#court_cases').val()
                };

                // default params
                // finalParams = defaultParams;

                //extend params
                // qq.extend(finalParams, newParams);

                // final params
                this.setParams(params);
            }
        }
    });

    qq(document.getElementById("trigger-upload")).attach("click", function() {
        galleryUploader.uploadStoredFiles();
    });
})(jQuery);