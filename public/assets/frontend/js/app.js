(function ($) {

    "use strict";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN':
                $('meta[name="csrf-token"]').attr('content')
        }
    });

    window.showToast = function (type, message) {

        if (typeof toastr === 'undefined') {
            console.log(message);
            return;
        }

        switch (type) {
            case 'success':
                toastr.success(message);
                break;

            case 'error':
                toastr.error(message);
                break;

            case 'warning':
                toastr.warning(message);
                break;

            case 'info':
                toastr.info(message);
                break;

            default:
                toastr.info(message);
                break;
        }
    };

    $(document).ajaxError(function (event, xhr) {

        if (xhr.status === 419) {
            showToast(
                'error',
                'Your session has expired. Please refresh the page.'
            );
            return;
        }

        if (xhr.status === 422) {
            showToast(
                'error',
                'Please check the form fields.'
            );
            return;
        }

        if (xhr.status >= 500) {
            showToast(
                'error',
                'Something went wrong. Please try again.'
            );
        }
    });

})(jQuery);
