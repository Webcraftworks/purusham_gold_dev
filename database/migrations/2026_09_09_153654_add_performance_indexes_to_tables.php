<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Products
        |--------------------------------------------------------------------------
        */
        Schema::table('products', function (Blueprint $table) {
            $table->index(
                ['status', 'created_at'],
                'products_status_created_at_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Product Variants
        |--------------------------------------------------------------------------
        */
        Schema::table('product_variants', function (Blueprint $table) {
            $table->index(
                ['product_id', 'stock'],
                'product_variants_product_id_stock_index'
            );

            $table->index(
                ['product_id', 'created_at'],
                'product_variants_product_id_created_at_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Product Images
        |--------------------------------------------------------------------------
        */
        Schema::table('product_images', function (Blueprint $table) {
            $table->index(
                ['product_id', 'status', 'sort_order'],
                'product_images_product_id_status_sort_order_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Blogs
        |--------------------------------------------------------------------------
        */
        Schema::table('blogs', function (Blueprint $table) {
            $table->index(
                ['status', 'published_at'],
                'blogs_status_published_at_index'
            );

            $table->index(
                ['blog_category_id', 'status'],
                'blogs_blog_category_id_status_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Reviews
        |--------------------------------------------------------------------------
        */
        Schema::table('reviews', function (Blueprint $table) {
            $table->index(
                ['product_id', 'is_approved', 'created_at'],
                'reviews_product_id_approved_created_at_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Orders
        |--------------------------------------------------------------------------
        */
        Schema::table('orders', function (Blueprint $table) {
            $table->index(
                ['user_id', 'created_at'],
                'orders_user_id_created_at_index'
            );

            $table->index(
                ['status', 'created_at'],
                'orders_status_created_at_index'
            );

            $table->index(
                ['payment_status', 'created_at'],
                'orders_payment_status_created_at_index'
            );

            $table->index(
                ['created_at'],
                'orders_created_at_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Order Items
        |--------------------------------------------------------------------------
        */
        Schema::table('order_items', function (Blueprint $table) {
            $table->index(
                ['order_id', 'product_id'],
                'order_items_order_id_product_id_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */
        Schema::table('payments', function (Blueprint $table) {
            $table->index(
                ['order_id', 'status'],
                'payments_order_id_status_index'
            );

            $table->index(
                ['gateway_order_id'],
                'payments_gateway_order_id_index'
            );

            $table->index(
                ['gateway_payment_id'],
                'payments_gateway_payment_id_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Shipping Labels
        |--------------------------------------------------------------------------
        */
        Schema::table('shipping_labels', function (Blueprint $table) {
            $table->index(
                ['status'],
                'shipping_labels_status_index'
            );

            $table->index(
                ['tracking_number'],
                'shipping_labels_tracking_number_index'
            );

            $table->index(
                ['awb_code'],
                'shipping_labels_awb_code_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Cart Items
        |--------------------------------------------------------------------------
        */
        Schema::table('cart_items', function (Blueprint $table) {
            $table->index(
                ['product_variant_id'],
                'cart_items_product_variant_id_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Cities
        |--------------------------------------------------------------------------
        */
        Schema::table('cities', function (Blueprint $table) {
            $table->index(
                ['state_id', 'status'],
                'cities_state_id_status_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | States
        |--------------------------------------------------------------------------
        */
        Schema::table('states', function (Blueprint $table) {
            $table->index(
                ['status'],
                'states_status_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Countries
        |--------------------------------------------------------------------------
        */
        Schema::table('countries', function (Blueprint $table) {
            $table->index(
                ['status'],
                'countries_status_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Coupons
        |--------------------------------------------------------------------------
        */
        Schema::table('coupons', function (Blueprint $table) {
            $table->index(
                ['is_active', 'start_date', 'expiry_date'],
                'coupons_active_dates_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Enquiries
        |--------------------------------------------------------------------------
        */
        Schema::table('enquiries', function (Blueprint $table) {
            $table->index(
                ['status', 'created_at'],
                'enquiries_status_created_at_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        Schema::table('users', function (Blueprint $table) {
            $table->index(
                ['status', 'created_at'],
                'users_status_created_at_index'
            );

            $table->index(
                ['mobile'],
                'users_mobile_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Addresses
        |--------------------------------------------------------------------------
        */
        Schema::table('addresses', function (Blueprint $table) {
            $table->index(
                ['user_id', 'is_default'],
                'addresses_user_id_default_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Testimonials
        |--------------------------------------------------------------------------
        */
        Schema::table('testimonials', function (Blueprint $table) {
            $table->index(
                ['status', 'created_at'],
                'testimonials_status_created_at_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Newsletter Subscribers
        |--------------------------------------------------------------------------
        */
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->index(
                ['is_active'],
                'newsletter_subscribers_active_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_status_created_at_index');
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex('product_variants_product_id_stock_index');
            $table->dropIndex('product_variants_product_id_created_at_index');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex(
                'product_images_product_id_status_sort_order_index'
            );
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropIndex('blogs_status_published_at_index');
            $table->dropIndex('blogs_blog_category_id_status_index');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(
                'reviews_product_id_approved_created_at_index'
            );
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_id_created_at_index');
            $table->dropIndex('orders_status_created_at_index');
            $table->dropIndex('orders_payment_status_created_at_index');
            $table->dropIndex('orders_created_at_index');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex(
                'order_items_order_id_product_id_index'
            );
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_order_id_status_index');
            $table->dropIndex('payments_gateway_order_id_index');
            $table->dropIndex('payments_gateway_payment_id_index');
        });

        Schema::table('shipping_labels', function (Blueprint $table) {
            $table->dropIndex('shipping_labels_status_index');
            $table->dropIndex('shipping_labels_tracking_number_index');
            $table->dropIndex('shipping_labels_awb_code_index');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropIndex('cart_items_product_variant_id_index');
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->dropIndex('cities_state_id_status_index');
        });

        Schema::table('states', function (Blueprint $table) {
            $table->dropIndex('states_status_index');
        });

        Schema::table('countries', function (Blueprint $table) {
            $table->dropIndex('countries_status_index');
        });

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropIndex('coupons_active_dates_index');
        });

        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropIndex('enquiries_status_created_at_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_status_created_at_index');
            $table->dropIndex('users_mobile_index');
        });

        Schema::table('addresses', function (Blueprint $table) {
            $table->dropIndex('addresses_user_id_default_index');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex(
                'testimonials_status_created_at_index'
            );
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropIndex(
                'newsletter_subscribers_active_index'
            );
        });
    }
};
