(function ($) {

    "use strict";


    /*
    |--------------------------------------------------------------------------
    | CSRF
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
    | Sidebar Toggle
    |--------------------------------------------------------------------------
    */

    $('#sidebarToggle').on('click', function () {

        const sidebar = $('.admin-sidebar');

        if (window.innerWidth <= 767.98) {
            sidebar.toggleClass('show');
            return;
        }

        $('.admin-wrapper').toggleClass('sidebar-collapsed');

    });

    $(document).on('click', function (event) {
        if (
            window.innerWidth <= 767.98 &&
            $('.admin-sidebar').hasClass('show') &&
            !$(event.target).closest('.admin-sidebar, #sidebarToggle').length
        ) {
            $('.admin-sidebar').removeClass('show');
        }
    });

    $('#adminNotificationBtn').on('click', function () {
        window.location.href = $(this).data('url');
    });

    function loadEnquiryNotification() {
        const button = $('#adminNotificationBtn');

        if (!button.length) {
            return;
        }

        $.get(button.data('count-url'), function (response) {
            if (response.success) {
                $('.notification-count').text(response.unread)
                    .toggle(response.unread > 0);
            }
        });
    }

    loadEnquiryNotification();


    /*
    |--------------------------------------------------------------------------
    | Global Toast
    |--------------------------------------------------------------------------
    */

    window.adminToast = function (type, message) {

        if (
            typeof toastr !== 'undefined' &&
            typeof toastr[type] === 'function'
        ) {

            toastr[type](message);

        }

    };


    /*
    |--------------------------------------------------------------------------
    | Global AJAX Errors
    |--------------------------------------------------------------------------
    */

    $(document).ajaxError(function (event, xhr) {

        if (xhr.status === 419) {

            adminToast(
                'error',
                'Session expired. Please refresh the page.'
            );

        }

        else if (xhr.status === 422) {

            adminToast(
                'error',
                'Please check the submitted information.'
            );

        }

        else if (xhr.status >= 500) {

            adminToast(
                'error',
                'Server error. Please try again.'
            );

        }

    });


})(jQuery);

/**
 * Global Admin Toast
 */
window.showToast = function (type, message) {

    if (typeof toastr === 'undefined') {
        console.error('Toastr is not loaded.');
        return;
    }

    toastr.options = {
        closeButton: true,
        progressBar: true,
        newestOnTop: true,
        preventDuplicates: true,
        positionClass: 'toast-top-right',
        timeOut: 3000,
        extendedTimeOut: 1000,
        showDuration: 200,
        hideDuration: 200,
        showMethod: 'fadeIn',
        hideMethod: 'fadeOut'
    };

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
