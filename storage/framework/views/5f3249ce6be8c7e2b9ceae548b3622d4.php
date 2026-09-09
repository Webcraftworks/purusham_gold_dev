

<?php $__env->startSection('title', 'Analytics | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid analytics-page">
    <div class="analytics-heading">
        <div>
            <span class="admin-dashboard-kicker">PURUSHAM GOLD / BUSINESS INTELLIGENCE</span>
            <h2 class="mb-1">Analytics</h2>
            <p class="text-muted mb-0">Track sales, costs, profit and order performance.</p>
        </div>
        <div class="analytics-filter">
            <input type="date" id="analyticsFrom" class="form-control">
            <span>to</span>
            <input type="date" id="analyticsTo" class="form-control">
            <button type="button" id="analyticsApply" class="btn btn-gold"><i class="bi bi-arrow-repeat"></i></button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="analytics-metric revenue"><span>Net Revenue</span><strong id="metricRevenue">Rs. 0</strong><small>After discounts</small></div></div>
        <div class="col-6 col-xl-3"><div class="analytics-metric cost"><span>Product Cost</span><strong id="metricCost">Rs. 0</strong><small>Based on variant cost price</small></div></div>
        <div class="col-6 col-xl-3"><div class="analytics-metric profit"><span>Gross Profit</span><strong id="metricProfit">Rs. 0</strong><small>Before shipping expense</small></div></div>
        <div class="col-6 col-xl-3"><div class="analytics-metric margin"><span>Profit Margin</span><strong id="metricMargin">0%</strong><small id="metricRange">Selected period</small></div></div>
    </div>

    <div id="costWarning" class="alert alert-warning d-none" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Some sold items have no Cost Price. Enter Cost Price in Products to see accurate profit.
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-8"><div class="admin-card analytics-chart-card"><div class="admin-panel-heading"><div><span>PERFORMANCE</span><h3>Revenue, cost &amp; profit</h3></div><i class="bi bi-activity admin-heading-icon"></i></div><div class="analytics-chart"><canvas id="profitChart"></canvas></div></div></div>
        <div class="col-12 col-xl-4"><div class="admin-card analytics-chart-card"><div class="admin-panel-heading"><div><span>PAYMENTS</span><h3>Collection mix</h3></div><i class="bi bi-wallet2 admin-heading-icon"></i></div><div class="analytics-doughnut"><canvas id="paymentChart"></canvas></div><div id="paymentLegend" class="analytics-legend"></div></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3"><div class="analytics-mini"><span>Total orders</span><strong id="metricOrders">0</strong></div></div>
        <div class="col-6 col-xl-3"><div class="analytics-mini"><span>Average order value</span><strong id="metricAov">Rs. 0</strong></div></div>
        <div class="col-6 col-xl-3"><div class="analytics-mini"><span>Discounts given</span><strong id="metricDiscounts">Rs. 0</strong></div></div>
        <div class="col-6 col-xl-3"><div class="analytics-mini"><span>Shipping collected</span><strong id="metricShipping">Rs. 0</strong></div></div>
    </div>

    <div class="admin-card"><div class="admin-panel-heading"><div><span>PRODUCT PERFORMANCE</span><h3>Top selling products</h3></div><i class="bi bi-bar-chart admin-heading-icon"></i></div><div class="table-responsive"><table class="table admin-dashboard-table align-middle mb-0"><thead><tr><th>Product</th><th>Units sold</th><th>Sales</th><th>Gross profit</th></tr></thead><tbody id="topProducts"><tr><td colspan="4" class="text-center py-4">Loading analytics...</td></tr></tbody></table></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.analytics-heading{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:28px}.analytics-filter{display:flex;align-items:center;gap:8px}.analytics-filter .form-control{min-width:145px;background:#0b0b0b;color:#eee;border-color:rgba(212,164,60,.25)}.analytics-metric,.analytics-mini{background:linear-gradient(145deg,#15130f,#0b0b0b);border:1px solid rgba(212,164,60,.18);border-radius:10px;padding:20px;min-height:124px}.analytics-metric span,.analytics-mini span{display:block;color:#a99b7e;font-size:12px;text-transform:uppercase;letter-spacing:.08em}.analytics-metric strong{display:block;color:#f1d27d;font-size:28px;margin:10px 0 5px}.analytics-metric small{color:#777}.analytics-metric.cost strong{color:#d79b76}.analytics-metric.profit strong{color:#80c995}.analytics-metric.margin strong{color:#8dbed5}.analytics-mini{min-height:auto;padding:16px}.analytics-mini strong{display:block;color:#eee;font-size:22px;margin-top:7px}.analytics-chart-card{min-height:390px}.analytics-chart{height:300px;margin-top:20px}.analytics-doughnut{height:230px;margin:12px auto}.analytics-legend{display:grid;gap:8px}.analytics-legend div{display:flex;justify-content:space-between;color:#aaa;font-size:13px}.analytics-legend strong{color:#eee}.analytics-page .table{color:#cfc6b4}.analytics-page .table thead th{color:#8f846e;font-size:11px;text-transform:uppercase;letter-spacing:.08em;border-bottom-color:rgba(212,164,60,.18)}.analytics-page .table tbody td{border-bottom-color:rgba(255,255,255,.06)}@media(max-width:768px){.analytics-heading{align-items:stretch;flex-direction:column}.analytics-filter{flex-wrap:wrap}.analytics-filter .form-control{flex:1;min-width:120px}.analytics-filter .btn{width:100%}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
let profitChart;let paymentChart;const money=v=>'Rs. '+Number(v||0).toLocaleString('en-IN',{minimumFractionDigits:0,maximumFractionDigits:2});const esc=v=>$('<div>').text(v??'').html();
function loadAnalytics(){
    const from=$('#analyticsFrom').val(),to=$('#analyticsTo').val(),button=$('#analyticsApply');
    if(from&&to&&from>to){showToast('error','From date cannot be after To date.');return;}
    button.prop('disabled',true).addClass('loading');
    $.ajax({url:"<?php echo e(route('admin.analytics.data')); ?>",type:'GET',data:{from:from||'',to:to||''},cache:false,dataType:'json'}).done(function(r){if(!r.success)return;const s=r.summary;$('#metricRevenue').text(money(s.revenue));$('#metricCost').text(money(s.cost));$('#metricProfit').text(money(s.profit));$('#metricMargin').text(Number(s.margin).toFixed(1)+'%');$('#metricOrders').text(s.orders);$('#metricAov').text(money(s.average_order_value));$('#metricDiscounts').text(money(s.discounts));$('#metricShipping').text(money(s.shipping_collected));$('#metricRange').text(r.range.from+' to '+r.range.to);$('#costWarning').toggleClass('d-none',!s.missing_cost_items);renderProfit(r.chart);renderPayments(r.payment_methods);renderProducts(r.products);}).fail(function(xhr){showToast('error',xhr.responseJSON?.message||'Unable to load analytics.');}).always(function(){button.prop('disabled',false).removeClass('loading');});
}
function renderProfit(d){if(profitChart)profitChart.destroy();const canvas=document.getElementById('profitChart');if(!canvas)return;profitChart=new Chart(canvas,{type:'line',data:{labels:d.labels,datasets:[{label:'Revenue',data:d.revenue,borderColor:'#e8c46a',backgroundColor:'rgba(232,196,106,.12)',fill:true,tension:.35},{label:'Cost',data:d.cost,borderColor:'#d79b76',tension:.35},{label:'Profit',data:d.profit,borderColor:'#80c995',tension:.35}]},options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{labels:{color:'#c9b98e',usePointStyle:true}}},scales:{x:{grid:{display:false},ticks:{color:'#877c66'}},y:{beginAtZero:true,grid:{color:'rgba(212,164,60,.08)'},ticks:{color:'#a99463',callback:v=>'Rs. '+v}}}}});}
function renderPayments(m){if(paymentChart)paymentChart.destroy();const canvas=document.getElementById('paymentChart');if(!canvas)return;const l=Object.keys(m),v=l.map(k=>Number(m[k].amount)||0);paymentChart=new Chart(canvas,{type:'doughnut',data:{labels:l.map(k=>k.toUpperCase()),datasets:[{data:v,backgroundColor:['#e8c46a','#80c995','#8dbed5','#d79b76'],borderColor:'#111',borderWidth:3}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}}}});$('#paymentLegend').html(l.length?l.map(k=>`<div><span>${esc(k.toUpperCase())} (${m[k].orders})</span><strong>${money(m[k].amount)}</strong></div>`).join(''):'<div><span>No payments in selected period</span></div>');}
function renderProducts(p){$('#topProducts').html(p.length?p.map(x=>`<tr><td><strong>${esc(x.name)}</strong></td><td>${x.units}</td><td>${money(x.sales)}</td><td class="text-success">${money(x.profit)}</td></tr>`).join(''):'<tr><td colspan="4" class="text-center py-4">No sales in selected period.</td></tr>');}
$(function(){const t=new Date(),f=new Date();f.setDate(t.getDate()-29);const localDate=d=>{const y=d.getFullYear(),m=String(d.getMonth()+1).padStart(2,'0'),day=String(d.getDate()).padStart(2,'0');return `${y}-${m}-${day}`;};$('#analyticsTo').val(localDate(t));$('#analyticsFrom').val(localDate(f));$('#analyticsApply').on('click',loadAnalytics);$('#analyticsFrom,#analyticsTo').on('change',loadAnalytics);loadAnalytics();});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\analytics\index.blade.php ENDPATH**/ ?>