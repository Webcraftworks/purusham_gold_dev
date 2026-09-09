<?php $__env->startSection('title', 'My Addresses | Purusham Gold'); ?>

<?php $__env->startSection('content'); ?>

<div class="container py-5">

    <div class="d-flex justify-content-between
                align-items-center mb-4">

        <div>

            <small class="gold-text">
                ACCOUNT
            </small>

            <h1>
                My Addresses
            </h1>

        </div>

        <button
    type="button"
    class="btn btn-gold"
    id="openAddressModal"
>
    Add Address
</button>

    </div>


    <div
        id="addressList"
        class="row g-4"
    >

        <?php $__empty_1 = true; $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div
                class="col-md-6"
                id="address-<?php echo e($address->id); ?>"
            >

                <div class="account-card">

                    <?php if($address->is_default): ?>

                        <span class="badge bg-warning text-dark mb-3">
                            Default
                        </span>

                    <?php endif; ?>

                    <h5>
                        <?php echo e($address->name); ?>

                    </h5>

                    <p class="mb-1">
                        <?php echo e($address->mobile); ?>

                    </p>

                    <p class="text-secondary mb-3">

                        <?php echo e($address->address); ?>


                        <?php if($address->landmark): ?>
                            , <?php echo e($address->landmark); ?>

                        <?php endif; ?>

                        <br>

                        <?php echo e($address->city); ?>,
                        <?php echo e($address->state); ?>

                        - <?php echo e($address->pincode); ?>


                    </p>


                    <div class="d-flex gap-2">

                        <?php if(!$address->is_default): ?>

                            <button
                                class="btn btn-sm btn-outline-light"
                                onclick="setDefaultAddress(<?php echo e($address->id); ?>)"
                            >
                                Set Default
                            </button>

                        <?php endif; ?>


                        <button
                            class="btn btn-sm btn-outline-danger"
                            onclick="deleteAddress(<?php echo e($address->id); ?>)"
                        >
                            Delete
                        </button>

                    </div>

                </div>

            </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="col-12">

                <div class="account-card">

                    <p class="mb-0 text-secondary">
                        No saved addresses yet.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>



<div id="addressModal" class="address-modal" aria-hidden="true">
    <div class="address-modal-backdrop" data-close-address-modal="true"></div>

    <div class="address-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="addressModalTitle">
        <div class="address-modal-content">
            <form id="addressForm">
                <?php echo csrf_field(); ?>

                <div class="address-modal-header">
                    <h5 id="addressModalTitle">Add Address</h5>
                    <button type="button" class="address-modal-close" data-close-address-modal="true" aria-label="Close">×</button>
                </div>

                <div class="address-modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <select name="country" id="addressCountry" class="form-select" required>
                                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->name); ?>" data-phonecode="+<?php echo e($country->phonecode); ?>" <?php echo e($country->name === 'INDIA' ? 'selected' : ''); ?>>
                                        <?php echo e($country->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="invalid-feedback d-block" data-error-for="country"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">State</label>
                            <select name="state" id="addressState" class="form-select" required>
                                <option value="">Select state</option>
                                <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($state->state_name); ?>" data-state-id="<?php echo e($state->id); ?>"><?php echo e($state->state_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="invalid-feedback d-block" data-error-for="state"></div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Landmark</label>
                            <input type="text" name="landmark" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <select name="city" id="addressCity" class="form-select" required disabled>
                                <option value="">Select state first</option>
                            </select>
                            <div class="invalid-feedback d-block" data-error-for="city"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mobile</label>
                            <div class="input-group">
                                <select name="country_code" id="addressCountryCode" class="form-select" style="max-width: 130px;" required>
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="+<?php echo e($country->phonecode); ?>" data-country-name="<?php echo e($country->name); ?>" <?php echo e($country->name === 'INDIA' ? 'selected' : ''); ?>>
                                            <?php echo e($country->iso); ?> +<?php echo e($country->phonecode); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <input type="tel" name="mobile" class="form-control" inputmode="numeric" pattern="[0-9]{7,15}" maxlength="15" required>
                            </div>
                            <div class="invalid-feedback d-block" data-error-for="mobile"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control" inputmode="numeric" pattern="[1-9][0-9]{5}" maxlength="6" required>
                            <div class="invalid-feedback d-block" data-error-for="pincode"></div>
                        </div>
                    </div>
                </div>

                <div class="address-modal-footer">
                    <button type="button" class="btn btn-secondary" data-close-address-modal="true">Cancel</button>
                    <button type="submit" class="btn btn-gold">Save Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

function openAddressModal() {
    const modal = document.getElementById('addressModal');
    if (!modal) return;

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');

    const firstInput = modal.querySelector('input[name="name"]');
    if (firstInput) {
        setTimeout(() => firstInput.focus(), 50);
    }
}

function closeAddressModal() {
    const modal = document.getElementById('addressModal');
    if (!modal) return;

    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
}

const addressTrigger = document.getElementById('openAddressModal');

if (addressTrigger) {
    addressTrigger.addEventListener('click', function () {
        openAddressModal();
    });
}
document.addEventListener('click', function (event) {
    const closeTarget = event.target.closest('[data-close-address-modal="true"]');
    if (closeTarget) {
        closeAddressModal();
    }
});

window.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeAddressModal();
    }
});

const addressCities = <?php echo json_encode($cities, 15, 512) ?>;

function populateAddressCities() {
    const stateId = $('#addressState option:selected').data('state-id');
    const city = $('#addressCity');
    city.empty();

    if (!stateId) {
        city.append('<option value="">Select state first</option>').prop('disabled', true);
        return;
    }

    city.append('<option value="">Select city</option>');
    addressCities
        .filter(item => String(item.state_id) === String(stateId))
        .forEach(item => city.append(new Option(item.city_name, item.city_name)));
    city.prop('disabled', false);
}

$('#addressCountry').on('change', function () {
    const selected = $(this).find(':selected');
    $('#addressCountryCode').val(selected.data('phonecode'));
});

$('#addressState').on('change', populateAddressCities);

$('#addressForm input[name="mobile"]').on('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 15);
});

$('#addressForm input[name="mobile"], #addressForm input[name="pincode"]').on('beforeinput', function (event) {
    if (event.originalEvent?.data && /\D/.test(event.originalEvent.data)) {
        event.preventDefault();
    }
});

$('#addressForm input[name="pincode"]').on('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);
});

function showAddressValidationErrors(errors) {
    $('[data-error-for]').empty();
    $('#addressForm .is-invalid').removeClass('is-invalid');

    Object.entries(errors || {}).forEach(([field, messages]) => {
        const input = $(`#addressForm [name="${field}"]`);
        input.addClass('is-invalid');
        $(`[data-error-for="${field}"]`).text(messages[0]);
    });
}

$('#addressForm').on('submit', function (e) {

    e.preventDefault();

    const form = $(this);
    showAddressValidationErrors({});

    if (!this.checkValidity()) {
        this.reportValidity();
        return;
    }

    $.ajax({

        url: "<?php echo e(route('account.addresses.store')); ?>",

        type: "POST",

        data: form.serialize(),

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            location.reload();

        },

        error: function (xhr) {

            showAddressValidationErrors(xhr.responseJSON?.errors || {});

            showToast(
                'error',
                xhr.responseJSON?.message ||
                'Unable to save address.'
            );

        }

    });

});


function deleteAddress(id)
{
    $.ajax({

        url: `/account/addresses/${id}`,

        type: 'DELETE',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function (response) {

            $(`#address-${id}`).remove();

            showToast(
                'success',
                response.message
            );

        },

        error: function () {

            showToast(
                'error',
                'Unable to delete address.'
            );

        }

    });
}


function setDefaultAddress(id)
{
    $.ajax({

        url: `/account/addresses/${id}/default`,

        type: 'POST',

        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },

        success: function (response) {

            showToast(
                'success',
                response.message
            );

            location.reload();

        },

        error: function () {

            showToast(
                'error',
                'Unable to update default address.'
            );

        }

    });
}

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\account\addresses.blade.php ENDPATH**/ ?>