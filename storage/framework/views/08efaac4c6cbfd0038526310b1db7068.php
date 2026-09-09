<?php $__env->startSection('title', 'QR Code | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="admin-page-title">
        <small>BRAND TOOL</small>
        <h1>Website QR Code</h1>
        <p>Generate a QR code for the official Purusham Gold website.</p>
    </div>

    <section class="admin-card admin-qr-card">
        <div class="admin-qr-brand">
            <img src="<?php echo e(asset('assets/frontend/images/horizontel.png')); ?>" alt="Purusham Gold">
            <span>SCAN TO VISIT OUR WEBSITE</span>
        </div>

        <div id="websiteQrCode" class="admin-qr-code" aria-label="QR code for https://purushamgold.com"></div>
        <div class="admin-qr-url">https://purushamgold.com</div>

        <div class="admin-qr-actions">
            <button type="button" class="btn btn-gold" id="downloadQrCode"><i class="bi bi-download"></i> Download PNG</button>
            <button type="button" class="btn btn-outline-light" id="printQrCode"><i class="bi bi-printer"></i> Print QR</button>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .admin-qr-card { max-width: 600px; padding: 32px; text-align: center; }
    .admin-qr-brand { display: grid; justify-items: center; gap: 10px; padding-bottom: 22px; border-bottom: 1px solid rgba(212,164,60,.2); }
    .admin-qr-brand img { width: 220px; height: 72px; object-fit: contain; }
    .admin-qr-brand span { color: var(--pg-gold); font-size: 10px; font-weight: 800; letter-spacing: .16em; }
    .admin-qr-code { width: 300px; min-height: 300px; margin: 28px auto 18px; padding: 12px; display: grid; place-items: center; background: #fff; border: 6px solid var(--pg-gold); border-radius: 8px; }
    .admin-qr-code img, .admin-qr-code canvas { display: block; width: 100% !important; height: auto !important; image-rendering: pixelated; }
    .admin-qr-url { color: var(--pg-light-gold); font-size: 15px; font-weight: 800; }
    .admin-qr-actions { display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
    @media print {
        .admin-sidebar, .admin-topbar, .admin-page-title, .admin-qr-actions, .admin-qr-brand span, .admin-qr-url { display: none !important; }
        .admin-content { padding: 0; }
        .admin-qr-card { max-width: none; width: 100%; padding: 18mm; background: #fff; box-shadow: none; }
        .admin-qr-brand img { width: 260px; height: 90px; }
        .admin-qr-code { width: 100mm; min-height: 100mm; margin: 14mm auto 0; display: grid !important; visibility: visible !important; }
        .admin-qr-code img, .admin-qr-code canvas { display: block !important; visibility: visible !important; width: 100% !important; height: auto !important; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const qrElement = document.getElementById('websiteQrCode');
    new QRCode(qrElement, {
        text: 'https://purushamgold.com',
        width: 560,
        height: 560,
        colorDark: '#080808',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    document.getElementById('downloadQrCode').addEventListener('click', function () {
        const image = qrElement.querySelector('img') || qrElement.querySelector('canvas');
        const link = document.createElement('a');
        link.download = 'purusham-gold-website-qr.png';
        link.href = image.tagName === 'CANVAS' ? image.toDataURL('image/png') : image.src;
        link.click();
    });

    document.getElementById('printQrCode').addEventListener('click', function () {
        window.print();
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\qr-code.blade.php ENDPATH**/ ?>