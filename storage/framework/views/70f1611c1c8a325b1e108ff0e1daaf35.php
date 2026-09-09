<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?php echo e(csrf_token()); ?>">

      <link rel="icon" type="image/png" href="<?php echo e(asset('assets/frontend/images/favicon.png')); ?>">

      <?php
            $seoSettings = \App\Models\Setting::whereIn('key', [
                  'site_title', 'site_meta_description', 'site_meta_keywords',
                  'site_og_title', 'site_og_description', 'site_og_image',
                  'site_canonical_url', 'site_robots',
            ])->pluck('value', 'key');
            $seoTitle = trim($__env->yieldContent('title', $seoSettings->get('site_title', 'Purusham Gold')));
            $seoDescription = trim($__env->yieldContent('meta_description', $seoSettings->get('site_meta_description', 'Purusham Gold - Premium Ayurvedic Wellness')));
            $seoImage = trim($__env->yieldContent('og_image')) ?: $seoSettings->get('site_og_image');
      ?>

    <title>
            <?php echo e($seoTitle); ?>

    </title>

    <meta name="description"
              content="<?php echo e($seoDescription); ?>">

      <?php if($seoSettings->get('site_meta_keywords') || $__env->yieldContent('meta_keywords')): ?>
            <meta name="keywords" content="<?php echo e(trim($__env->yieldContent('meta_keywords', $seoSettings->get('site_meta_keywords')))); ?>">
      <?php endif; ?>

      <meta name="robots" content="<?php echo e(trim($__env->yieldContent('robots', $seoSettings->get('site_robots', 'index,follow')))); ?>">
      <link rel="canonical" href="<?php echo e(trim($__env->yieldContent('canonical_url', $seoSettings->get('site_canonical_url', url()->current()))) ?: url()->current()); ?>">
      <meta property="og:type" content="<?php echo e($__env->yieldContent('og_type', 'website')); ?>">
      <meta property="og:title" content="<?php echo e(trim($__env->yieldContent('og_title', $seoSettings->get('site_og_title', $seoTitle)))); ?>">
      <meta property="og:description" content="<?php echo e(trim($__env->yieldContent('og_description', $seoSettings->get('site_og_description', $seoDescription)))); ?>">
      <?php if($seoImage): ?>
            <meta property="og:image" content="<?php echo e(trim($seoImage)); ?>">
      <?php endif; ?>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="<?php echo e(asset('assets/frontend/css/app.css')); ?>?v=<?php echo e(filemtime(public_path('assets/frontend/css/app.css'))); ?>">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
          <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php echo $__env->yieldPushContent('styles'); ?>

</head>

<body class="<?php echo e(request()->routeIs('account.*') ? 'account-layout ' : ''); ?><?php echo e(request()->routeIs('products.show') ? 'product-layout' : ''); ?>">

      <?php echo $__env->make('frontend.partials.announcement-bar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php echo $__env->make('frontend.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    
    <main>

            <?php if(request()->routeIs('account.*')): ?>
                  <div class="account-back-wrap">
                        <button type="button" class="account-back-button" id="accountBackButton">
                              <i class="bi bi-arrow-left"></i>
                              Back
                        </button>
                  </div>
            <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>

    </main>


    
    <?php echo $__env->make('frontend.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    
    <?php echo $__env->make('frontend.partials.mobile-nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

      <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>

    <script src="<?php echo e(asset('assets/frontend/js/app.js')); ?>"></script>
      <script src="<?php echo e(asset('assets/frontend/js/gsap-animations.js')); ?>?v=<?php echo e(filemtime(public_path('assets/frontend/js/gsap-animations.js'))); ?>"></script>

      <script>
            (function () {
                  const menu = document.getElementById('mainNavbar');
                  if (!menu) return;

                  menu.addEventListener('show.bs.collapse', function () {
                        document.body.classList.add('mobile-menu-open');
                  });

                  menu.addEventListener('hide.bs.collapse', function () {
                        document.body.classList.remove('mobile-menu-open');
                  });
            })();
      </script>

      <?php if(request()->routeIs('account.*')): ?>
            <script>
                  document.getElementById('accountBackButton').addEventListener('click', function () {
                        if (document.referrer.indexOf(window.location.origin) === 0) {
                              window.history.back();
                              return;
                        }

                        window.location.href = '<?php echo e(route('account.dashboard')); ?>';
                  });
            </script>
      <?php endif; ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

      <?php if(auth()->check() && auth()->user()->google_id && blank(auth()->user()->mobile)): ?>
            <script>
                  document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                              customClass: {
                                    popup: 'pg-phone-popup'
                              },
                              title: 'Add your phone number',
                              text: 'Please add your phone number to continue using Purusham Gold.',
                              input: 'tel',
                              inputLabel: 'Phone number',
                              inputPlaceholder: 'Enter your phone number',
                              inputAttributes: {
                                    maxlength: 20,
                                    autocomplete: 'tel'
                              },
                              showCancelButton: false,
                              allowOutsideClick: false,
                              allowEscapeKey: false,
                              confirmButtonText: 'Update & Continue',
                              confirmButtonColor: '#d4a43c',
                              inputValidator: function (value) {
                                    if (!value || !/^[0-9+()\-\s]{7,20}$/.test(value)) {
                                          return 'Please enter a valid phone number.';
                                    }
                              },
                              preConfirm: function (mobile) {
                                    return fetch('<?php echo e(route('account.mobile.update')); ?>', {
                                          method: 'POST',
                                          headers: {
                                                'Content-Type': 'application/json',
                                                'Accept': 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                          },
                                          body: JSON.stringify({ mobile: mobile })
                                    }).then(function (response) {
                                          if (!response.ok) {
                                                throw new Error('Unable to update phone number.');
                                          }

                                          return response.json();
                                    }).catch(function (error) {
                                          Swal.showValidationMessage(error.message);
                                    });
                              }
                        }).then(function (result) {
                              if (result.isConfirmed) {
                                    window.location.reload();
                              }
                        });
                  });
            </script>
      <?php endif; ?>

</body>

</html>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views/layouts/frontend/app.blade.php ENDPATH**/ ?>