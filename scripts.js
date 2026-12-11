jQuery( document ).ready(function($) {

    $('#form-validation').on('submit', function(e) {

        e.preventDefault();
        $.ajax({
            url: site_info.ajax_url,
            type: 'POST',
            data: {
                action: 'fv_form_submit_handler',
                nonce: site_info.nonce,
                form_data: $(this).serialize()
            },
            success: function(response) {
                console.log(response);
            }
        });
        
    });

} );