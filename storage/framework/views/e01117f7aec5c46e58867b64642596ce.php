<header class="admin-topbar">

    <?php
        $currentAdmin = auth('admin')->user();
        $adminName = $currentAdmin?->name ?? 'Administrator';
        $adminRole = $currentAdmin?->role
            ? ucwords(str_replace('_', ' ', $currentAdmin->role))
            : 'Administrator';
    ?>

    <div class="topbar-left">

        <button type="button"
                class="sidebar-toggle"
                id="sidebarToggle">

            ☰

        </button>

        <div>

            <small>ADMIN PANEL</small>

            <strong>
                Purusham Gold
            </strong>

        </div>

    </div>


    <div class="topbar-right">

        <button type="button"
            class="notification-btn"
            id="adminNotificationBtn"
            data-url="<?php echo e(route('admin.enquiries.index')); ?>"
                data-count-url="<?php echo e(route('admin.enquiries.unread-count')); ?>"
            aria-label="View enquiries">

            🔔

            <span class="notification-count">
                0
            </span>

        </button>


        <div class="admin-profile">

            <div class="admin-avatar">
                <?php echo e(strtoupper(substr($adminName, 0, 1))); ?>

            </div>

            <div class="admin-profile-info">

                <strong>
                    <?php echo e($adminName); ?>

                </strong>

                <small>
                    <?php echo e($adminRole); ?>

                </small>

            </div>

        </div>

        <form method="POST"
              action="<?php echo e(route('admin.logout')); ?>"
              class="admin-logout-form">

            <?php echo csrf_field(); ?>

            <button type="submit"
                    class="admin-logout-btn"
                    title="Logout">
                Logout  <i class="bi bi-box-arrow-right me-1"></i>
            </button>

        </form>

    </div>

</header>
<?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\partials\topbar.blade.php ENDPATH**/ ?>