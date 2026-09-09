<?php $__env->startSection('title', 'Discover Purusham Gold | Campaign'); ?>
<?php $__env->startSection('meta_description', 'Discover Purusham Gold and request more information from our team.'); ?>

<?php $__env->startSection('content'); ?>
<main class="pg-campaign-page">
    <section class="pg-campaign-hero">
        <div class="container">
            <div class="pg-campaign-copy">
                <span class="pg-campaign-kicker">THE POWER OF AYURVEDA</span>
                <h1>Crafted for your<br><strong>daily wellness.</strong></h1>
                <p>A premium Ayurvedic blend with 12 powerful herbs and Shilajit for energy, strength and vitality.</p>
                <div class="pg-campaign-actions"><a href="<?php echo e(route('products.index')); ?>" class="btn btn-gold">Explore Products <i class="bi bi-arrow-up-right"></i></a><a href="#campaign-lead" class="pg-campaign-link">Get personal details <i class="bi bi-arrow-down"></i></a></div>
            </div>
            <div class="pg-campaign-hero-art"><img src="<?php echo e(asset('assets/frontend/images/purusham-gold-home-hero.png')); ?>" alt="Purusham Gold premium herbal blend"></div>
        </div>
    </section>
    <div class="pg-campaign-ribbon"><div class="container"><span>12 powerful herbs</span><i class="bi bi-stars"></i><span>Enriched with Shilajit</span><i class="bi bi-stars"></i><span>Premium daily wellness</span></div></div>
    <section class="pg-campaign-points" id="why-purusham">
        <div class="container"><div class="pg-campaign-section-heading"><span>WHY PURUSHAM GOLD</span><h2>One ritual.<br><em>Many reasons.</em></h2></div><div class="row g-0">
            <div class="col-md-6 col-lg-3"><div class="pg-campaign-point"><i class="bi bi-lightning-charge"></i><h3>Boosts stamina</h3><p>Supports everyday energy and strength.</p></div></div>
            <div class="col-md-6 col-lg-3"><div class="pg-campaign-point"><i class="bi bi-heart-pulse"></i><h3>Daily vitality</h3><p>Built for a consistent wellness routine.</p></div></div>
            <div class="col-md-6 col-lg-3"><div class="pg-campaign-point"><i class="bi bi-leaf"></i><h3>Herbal blend</h3><p>12 traditionally used powerful herbs.</p></div></div>
            <div class="col-md-6 col-lg-3"><div class="pg-campaign-point"><i class="bi bi-shield-check"></i><h3>Premium quality</h3><p>Crafted with care, clarity and trust.</p></div></div>
        </div></div>
    </section>
    <section class="pg-campaign-story"><div class="container"><div class="row align-items-center g-5"><div class="col-lg-6"><div class="pg-campaign-story-mark">12</div><span class="pg-campaign-kicker">A FORMULA WITH INTENTION</span><h2>Ancient ingredients.<br><strong>Modern discipline.</strong></h2><p>From Shilajit to carefully selected herbs, every element is brought together for men who want their daily wellness to feel considered, premium and easy to maintain.</p><a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-gold">Shop Purusham Gold <i class="bi bi-arrow-right"></i></a></div><div class="col-lg-6"><div class="pg-campaign-quote"><i class="bi bi-quote"></i><p>Make your everyday routine a little more intentional.</p><span>PURUSHAM GOLD</span></div></div></div></div></section>
    <section class="pg-campaign-final" id="campaign-lead"><div class="container"><div class="pg-campaign-final-copy"><span class="pg-campaign-kicker">YOUR NEXT WELLNESS RITUAL</span><h2>Get the details<br>that fit you.</h2><p>Leave your details and our team will contact you shortly.</p><a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-gold">View Products <i class="bi bi-arrow-up-right"></i></a></div><form id="campaignLeadForm" class="pg-campaign-form"><h3>Request campaign details</h3><label for="campaign-name">Name</label><input id="campaign-name" name="name" type="text" maxlength="150" required><label for="campaign-mobile">10-digit phone number</label><input id="campaign-mobile" name="mobile" type="text" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" required><label for="campaign-email">Email <span>(optional)</span></label><input id="campaign-email" name="email" type="email"><button type="submit" class="btn btn-gold w-100" id="campaignLeadSubmit">Submit Details <i class="bi bi-arrow-right"></i></button><div id="campaignLeadMessage" class="campaign-form-message"></div></form></div></section>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.pg-campaign-page { background:#090809; color:#eadfe0; overflow:hidden; }
.pg-campaign-hero { min-height:690px; display:flex; align-items:center; overflow:hidden; background:#080707; }
.pg-campaign-hero .container { position:relative; min-height:690px; display:flex; align-items:center; }
.pg-campaign-copy { max-width:600px; position:relative; z-index:2; padding:40px 0; }
.pg-campaign-kicker { color:#d4af37; letter-spacing:.24em; font-weight:700; font-size:.76rem; }
.pg-campaign-copy h1 { font-family:Georgia,serif; font-size:clamp(3.2rem,6vw,6.2rem); line-height:.97; margin:22px 0; letter-spacing:0; }
.pg-campaign-copy h1 strong,.pg-campaign-story h2 strong { color:#f0cf70; font-weight:400; }
.pg-campaign-copy p { max-width:500px; color:#c9bec0; font-size:1.13rem; line-height:1.8; margin-bottom:30px; }
.pg-campaign-actions { display:flex; align-items:center; gap:28px; flex-wrap:wrap; }.pg-campaign-link { color:#f0cf70; font-size:.9rem; }.pg-campaign-link i { margin-left:7px; }
.pg-campaign-hero-art { position:absolute; inset:0 -42vw 0 5%; opacity:.92; }.pg-campaign-hero-art:after { content:""; position:absolute; inset:0; background:linear-gradient(90deg,#080707 0%,rgba(8,7,7,.5) 38%,transparent 70%); }.pg-campaign-hero-art img { width:100%; height:100%; object-fit:cover; object-position:center; }
.pg-campaign-ribbon { background:#c9982e; color:#160f08; padding:15px 0; font-weight:700; letter-spacing:.08em; text-transform:uppercase; font-size:.75rem; }.pg-campaign-ribbon .container { display:flex; align-items:center; justify-content:center; gap:25px; }.pg-campaign-ribbon i { font-size:1rem; }
.pg-campaign-points { padding:105px 0 0; background:#100e10; }.pg-campaign-section-heading { margin-bottom:55px; }.pg-campaign-section-heading span { color:#d4af37; letter-spacing:.22em; font-size:.75rem; font-weight:700; }.pg-campaign-section-heading h2 { font:400 clamp(2.5rem,5vw,4.8rem)/1 Georgia,serif; margin:17px 0 0; }.pg-campaign-section-heading h2 em { color:#f0cf70; font-style:normal; }
.pg-campaign-point { min-height:235px; padding:35px 28px; border-top:1px solid rgba(212,175,55,.45); border-right:1px solid rgba(212,175,55,.18); transition:background .25s,transform .25s; }.pg-campaign-point:hover { background:rgba(212,175,55,.07); transform:translateY(-5px); }.pg-campaign-point i { color:#d4af37; font-size:1.9rem; }.pg-campaign-point h3 { margin:28px 0 12px; font:400 1.35rem Georgia,serif; color:#f0cf70; }.pg-campaign-point p { color:#a99d9f; line-height:1.7; margin:0; }
.pg-campaign-story { padding:120px 0; background:radial-gradient(circle at 80% 50%,rgba(122,48,72,.32),transparent 35%),#171014; }.pg-campaign-story h2 { font:400 clamp(2.5rem,5vw,4.7rem)/1.02 Georgia,serif; margin:20px 0 24px; }.pg-campaign-story p { color:#b9aeb0; line-height:1.9; max-width:520px; }.pg-campaign-story-mark { color:rgba(212,175,55,.16); font:700 9rem/.7 Georgia,serif; position:absolute; }.pg-campaign-quote { border-left:1px solid #d4af37; padding:35px 45px; max-width:460px; }.pg-campaign-quote i { color:#d4af37; font-size:2.5rem; }.pg-campaign-quote p { color:#f0cf70; font:400 2.2rem/1.2 Georgia,serif; }.pg-campaign-quote span { color:#a99d9f; letter-spacing:.2em; font-size:.72rem; }
.btn-outline-gold { border:1px solid #d4af37; color:#f0cf70; border-radius:2px; padding:12px 20px; }.btn-outline-gold:hover { background:#d4af37; color:#120d08; }
.pg-campaign-final { padding:110px 0; background:linear-gradient(120deg,#080707,#291620); }.pg-campaign-final .container { display:grid; grid-template-columns:1fr 420px; gap:70px; align-items:center; }.pg-campaign-final h2 { font:400 clamp(2.7rem,5vw,5rem) Georgia,serif; margin:20px 0 14px; }.pg-campaign-final p { color:#b9aeb0; margin:0 0 30px; }.pg-campaign-form { background:#141014; border:1px solid rgba(212,175,55,.55); padding:32px; }.pg-campaign-form h3 { color:#f0cf70; font:400 1.7rem Georgia,serif; margin:0 0 24px; }.pg-campaign-form label { display:block; color:#b9aeb0; font-size:.8rem; margin:14px 0 6px; }.pg-campaign-form label span { color:#766b6e; }.pg-campaign-form input { width:100%; background:#090809; color:#fff; border:1px solid rgba(212,175,55,.3); padding:12px 13px; outline:0; }.pg-campaign-form input:focus { border-color:#d4af37; }.campaign-form-message { min-height:20px; margin-top:12px; color:#f0cf70; font-size:.85rem; }
@media (max-width:767px) { .pg-campaign-hero,.pg-campaign-hero .container { min-height:740px; align-items:flex-start; }.pg-campaign-copy { padding-top:80px; }.pg-campaign-copy h1 { font-size:3.3rem; }.pg-campaign-hero-art { inset:35% -120% 0 -70%; opacity:.72; }.pg-campaign-hero-art:after { background:linear-gradient(180deg,#080707 0%,transparent 45%,rgba(8,7,7,.5) 100%); }.pg-campaign-ribbon .container { flex-wrap:wrap; gap:10px 18px; text-align:center; }.pg-campaign-ribbon span:last-child,.pg-campaign-ribbon i:last-of-type { display:none; }.pg-campaign-points { padding-top:75px; }.pg-campaign-point { min-height:190px; }.pg-campaign-story { padding:80px 0; }.pg-campaign-quote { margin-top:20px; padding:25px; }.pg-campaign-quote p { font-size:1.8rem; }.pg-campaign-final .container { display:block; }.pg-campaign-form { margin-top:48px; } }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('campaignLeadForm');
    const mobile = document.getElementById('campaign-mobile');
    const message = document.getElementById('campaignLeadMessage');
    mobile.addEventListener('input', function () { this.value = this.value.replace(/\D/g, '').slice(0, 10); });
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const button = document.getElementById('campaignLeadSubmit');
        const data = new FormData(form);
        button.disabled = true;
        button.innerHTML = 'Sending...';
        message.textContent = '';
        fetch('<?php echo e(route('campaign.enquiry.store')); ?>', { method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN':'<?php echo e(csrf_token()); ?>'}, body:data })
            .then(response => response.json().then(payload => { if (!response.ok) throw new Error(payload.message || 'Unable to submit details.'); return payload; }))
            .then(payload => { form.reset(); message.textContent = payload.message; })
            .catch(error => { message.textContent = error.message; })
            .finally(() => { button.disabled = false; button.innerHTML = 'Submit Details <i class="bi bi-arrow-right"></i>'; });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\frontend\pages\campaign.blade.php ENDPATH**/ ?>