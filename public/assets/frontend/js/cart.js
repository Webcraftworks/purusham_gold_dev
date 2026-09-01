$(document).ready(function () {

    // -----------------------------------------
    // Update Quantity
    // -----------------------------------------

    $(document).on('change', '.cart-quantity', function () {

        const input = $(this);

        const itemId = input.data('item-id');

        const quantity = parseInt(input.val());

        if (!quantity || quantity < 1) {

            showToast(
                'error',
                'Quantity must be at least 1.'
            );

            return;
        }

        $.ajax({

            url: '/cart/item/' + itemId + '/update',

            type: 'POST',

            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                quantity: quantity
            },

            beforeSend: function () {

                input.prop('disabled', true);
            },

            success: function (response) {

                if (response.success) {

                    showToast(
                        'success',
                        response.message
                    );

                    setTimeout(function () {
                        window.location.reload();
                    }, 500);
                }

            },

            error: function (xhr) {

                showToast(
                    'error',
                    xhr.responseJSON?.message ||
                    'Unable to update cart.'
                );
            },

            complete: function () {

                input.prop('disabled', false);
            }

        });

    });


    // -----------------------------------------
    // Remove Item
    // -----------------------------------------

    $(document).on(
        'click',
        '.remove-cart-item',
        function () {

            const button = $(this);

            const itemId =
                button.data('item-id');

            $.ajax({

                url: '/cart/item/' + itemId,

                type: 'POST',

                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    _method: 'DELETE'
                },

                beforeSend: function () {

                    button.prop('disabled', true);
                },

                success: function (response) {

                    $('#cart-item-' + itemId)
                        .fadeOut(300, function () {
                            $(this).remove();
                            window.location.reload();
                        });

                    showToast(
                        'success',
                        response.message
                    );
                },

                error: function (xhr) {

                    button.prop('disabled', false);

                    showToast(
                        'error',
                        xhr.responseJSON?.message ||
                        'Unable to remove item.'
                    );
                }

            });

        }
    );


    // -----------------------------------------
    // Clear Cart
    // -----------------------------------------

    $('#clearCartBtn').on('click', function () {

        if (!confirm('Are you sure you want to clear your cart?')) {
            return;
        }

        const button = $(this);

        $.ajax({

            url: '/cart/clear',

            type: 'POST',

            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _method: 'DELETE'
            },

            beforeSend: function () {

                button.prop('disabled', true);
            },

            success: function (response) {

                showToast(
                    'success',
                    response.message
                );

                setTimeout(function () {
                    window.location.reload();
                }, 500);
            },

            error: function (xhr) {

                button.prop('disabled', false);

                showToast(
                    'error',
                    xhr.responseJSON?.message ||
                    'Unable to clear cart.'
                );
            }

        });

    });

});