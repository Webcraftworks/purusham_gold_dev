<?php $__env->startSection('title', 'Dashboard | Admin Panel'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $currentHour = now()->hour;
    $greeting = match (true) {
        $currentHour < 12 => 'Good morning',
        $currentHour < 17 => 'Good afternoon',
        $currentHour < 21 => 'Good evening',
        default => 'Good night',
    };
?>

<div class="container-fluid">

    <div class="admin-dashboard-heading">
        <div>
            <span class="admin-dashboard-kicker">PURUSHAM GOLD / CONTROL CENTRE</span>
            <h2 class="mb-1"><?php echo e($greeting); ?>, Administrator</h2>
            <p class="text-muted mb-0">Here is what is happening across your store.</p>
        </div>
        <div class="admin-dashboard-date">
            <i class="bi bi-calendar3"></i>
            <?php echo e(now()->format('d M Y')); ?>

        </div>
    </div>

    <div class="row g-4">
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card admin-stat-primary">
                <div class="admin-stat-icon"><i class="bi bi-box-seam"></i></div>
                <span>Products</span>
                <h3 id="statProducts">0</h3>
                <small>Active catalogue</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon"><i class="bi bi-bag-check"></i></div>
                <span>Orders</span>
                <h3 id="statOrders">0</h3>
                <small><strong id="statPendingOrders">0</strong> need attention</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon"><i class="bi bi-people"></i></div>
                <span>Customers</span>
                <h3 id="statCustomers">0</h3>
                <small>Registered accounts</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon"><i class="bi bi-chat-square-text"></i></div>
                <span>Enquiries</span>
                <h3 id="statEnquiries">0</h3>
                <small>Customer conversations</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon"><i class="bi bi-star"></i></div>
                <span>Reviews</span>
                <h3 id="statReviews">0</h3>
                <small><strong id="statPendingReviews">0</strong> pending approval</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon"><i class="bi bi-journal-text"></i></div>
                <span>Blogs</span>
                <h3 id="statBlogs">0</h3>
                <small>Published content</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card admin-financial-stat">
                <div class="admin-stat-icon"><i class="bi bi-currency-rupee"></i></div>
                <span>Total Revenue</span>
                <h3 id="statRevenue">Rs. 0</h3>
                <small>Across all orders</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card admin-financial-stat">
                <div class="admin-stat-icon"><i class="bi bi-wallet2"></i></div>
                <span>Advance Received</span>
                <h3 id="statAdvanceReceived">Rs. 0</h3>
                <small>Collected in advance</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="admin-stat-card admin-financial-stat">
                <div class="admin-stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <span>Pending Amount</span>
                <h3 id="statPendingAmount">Rs. 0</h3>
                <small>Due from orders</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-12 col-xl-8">
            <div class="admin-card admin-dashboard-chart-card">
                <div class="admin-panel-heading">
                    <div>
                        <span>STORE PERFORMANCE</span>
                        <h3>Orders &amp; revenue</h3>
                    </div>
                    <span class="admin-panel-period"><i class="bi bi-activity"></i> Last 7 days</span>
                </div>
                <div class="admin-chart-wrap">
                    <canvas id="ordersRevenueChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="admin-card admin-status-card">
                <div class="admin-panel-heading">
                    <div>
                        <span>ORDER HEALTH</span>
                        <h3>Order status</h3>
                    </div>
                    <i class="bi bi-pie-chart admin-heading-icon"></i>
                </div>
                <div id="orderStatusList" class="admin-status-list">
                    <div class="admin-dashboard-loading">Loading status...</div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card admin-recent-orders mt-4">
        <div class="admin-panel-heading">
            <div>
                <span>LIVE ACTIVITY</span>
                <h3>Recent orders</h3>
            </div>
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="admin-panel-link">View all <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table admin-dashboard-table align-middle mb-0">
                <thead><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                <tbody id="recentOrdersBody"><tr><td colspan="5" class="text-center py-4">Loading recent orders...</td></tr></tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<script>
let ordersRevenueChart;

$(document).ready(function () {

    loadDashboardStats();

});


function loadDashboardStats()
{
    $.ajax({

        url: "<?php echo e(route('admin.dashboard.stats')); ?>",

        type: "GET",

        success: function (response) {

            if (!response.success) {
                return;
            }

            const data = response.data;

            $('#statProducts').text(data.products);
            $('#statOrders').text(data.orders);
            $('#statCustomers').text(data.customers);
            $('#statEnquiries').text(data.enquiries);
            $('#statReviews').text(data.reviews);
            $('#statBlogs').text(data.blogs);
            $('#statPendingOrders').text(data.pending_orders);
            $('#statPendingReviews').text(data.pending_reviews);
            $('#statRevenue').text(formatCurrency(data.financials.revenue));
            $('#statAdvanceReceived').text(formatCurrency(data.financials.advance_received));
            $('#statPendingAmount').text(formatCurrency(data.financials.pending_amount));
            renderPerformanceChart(data.chart);
            renderOrderStatuses(data.order_statuses);
            renderRecentOrders(data.recent_orders);

        },

        error: function () {

            showToast(
                'error',
                'Unable to load dashboard statistics.'
            );

        }

    });
}

function renderPerformanceChart(chartData) {
    const context = document.getElementById('ordersRevenueChart');
    if (typeof Chart === 'undefined' || !context) return;

    if (ordersRevenueChart) ordersRevenueChart.destroy();

    ordersRevenueChart = new Chart(context, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Revenue',
                    data: chartData.revenue,
                    borderColor: '#e8c46a',
                    backgroundColor: 'rgba(232,196,106,.12)',
                    fill: true,
                    tension: .4,
                    yAxisID: 'revenue',
                    pointRadius: 4,
                    pointBackgroundColor: '#e8c46a'
                },
                {
                    label: 'Orders',
                    data: chartData.orders,
                    borderColor: '#9b6d37',
                    backgroundColor: 'transparent',
                    tension: .4,
                    yAxisID: 'orders',
                    pointRadius: 4,
                    pointBackgroundColor: '#9b6d37'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { labels: { color: '#c9b98e', usePointStyle: true, boxWidth: 8 } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#877c66' } },
                revenue: { position: 'left', beginAtZero: true, grid: { color: 'rgba(212,164,60,.08)' }, ticks: { color: '#a99463', callback: value => 'Rs. ' + value } },
                orders: { position: 'right', beginAtZero: true, grid: { display: false }, ticks: { color: '#877c66', precision: 0 } }
            }
        }
    });
}

function renderOrderStatuses(statuses) {
    const labels = { pending: 'Pending', confirmed: 'Confirmed', processing: 'Processing', shipped: 'Shipped', delivered: 'Delivered', cancelled: 'Cancelled' };
    const classes = { pending: 'warning', confirmed: 'info', processing: 'primary', shipped: 'gold', delivered: 'success', cancelled: 'danger' };
    const total = Object.values(statuses).reduce((sum, value) => sum + value, 0) || 1;

    $('#orderStatusList').html(Object.keys(labels).map(status => `
        <div class="admin-status-row">
            <div class="admin-status-label"><span class="status-dot ${classes[status]}"></span>${labels[status]}<strong>${statuses[status]}</strong></div>
            <div class="admin-status-track"><span class="admin-status-fill ${classes[status]}" style="width:${Math.round(statuses[status] / total * 100)}%"></span></div>
        </div>
    `).join(''));
}

function renderRecentOrders(orders) {
    if (!orders.length) {
        $('#recentOrdersBody').html('<tr><td colspan="5" class="text-center py-4">No orders yet.</td></tr>');
        return;
    }

    $('#recentOrdersBody').html(orders.map(order => `
        <tr>
            <td><strong>#${escapeHtml(order.order_number)}</strong></td>
            <td>${escapeHtml(order.customer_name)}</td>
            <td>Rs. ${Number(order.total_amount).toFixed(2)}</td>
            <td><span class="admin-order-status ${order.status}">${escapeHtml(order.status)}</span></td>
            <td>${escapeHtml(order.created_at)}</td>
        </tr>
    `).join(''));
}

function escapeHtml(value) {
    return $('<div>').text(value ?? '').html();
}

function formatCurrency(value) {
    return 'Rs. ' + Number(value || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
}

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\dashboard\index.blade.php ENDPATH**/ ?>