(function ($) {

    "use strict";


    /*
    |--------------------------------------------------------------------------
    | AJAX Setup
    |--------------------------------------------------------------------------
    */

    $.ajaxSetup({

        headers: {

            'X-CSRF-TOKEN':
                $('meta[name="csrf-token"]').attr('content')

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Global Toastr
    |--------------------------------------------------------------------------
    */

    window.showToast = function (type, message) {

        if (typeof toastr === 'undefined') {
            return;
        }

        toastr[type](message);

    };


    /*
    |--------------------------------------------------------------------------
    | Global AJAX Error Handler
    |--------------------------------------------------------------------------
    */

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