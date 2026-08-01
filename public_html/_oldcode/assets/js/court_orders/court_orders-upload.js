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
                    zone: jQuery('#uploadcourtorders #zone').val(),
                    district: jQuery('#uploadcourtorders #district').val(),
                    court_type: jQuery('#uploadcourtorders #court_type').val(),
                    case_number: jQuery('#uploadcourtorders #case_number').val(),
                    document_date: jQuery('#uploadcourtorders #document_date').val(),
                    case_title: jQuery('#uploadcourtorders #case_title').val(),
                    property_address: jQuery('#uploadcourtorders #property_address').val()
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