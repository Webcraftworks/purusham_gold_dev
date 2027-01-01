<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Setting;
use App\Support\WhatsAppOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppOrderTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = [], int $stock = 5): Product
    {
        $product = Product::create($attributes + [
            'name' => 'Honey & Garlic Blend',
            'slug' => 'honey-garlic',
            'status' => 'active',
            'sku' => 'HG-1',
            'short_description' => 'Daily wellness blend',
            'meta_keywords' => 'honey',
            'authenticity_code' => 'ABC123',
        ]);

        $product->variants()->create(['weight' => '250 g', 'sku' => 'HG-250', 'price' => 1299, 'sale_price' => 999, 'stock' => $stock]);
        $product->variants()->create(['weight' => '500 g', 'sku' => 'HG-500', 'price' => 1999, 'stock' => $stock]);

        return $product->load('variants');
    }

    public function test_product_page_links_to_whatsapp_with_product_details(): void
    {
        $product = $this->product();
        $url = WhatsAppOrder::productUrl($product, $product->variants->first());

        $this->assertStringStartsWith('https://wa.me/918976453212?text=', $url);
        $message = rawurldecode(explode('?text=', $url)[1]);
        $this->assertStringContainsString('Honey & Garlic Blend', $message);
        $this->assertStringContainsString('₹999.00', $message);
        $this->assertStringContainsString('/products/honey-garlic', $message);

        $this->get('/products/honey-garlic')
            ->assertOk()
            ->assertSee('Order on WhatsApp')
            ->assertSee($url)
            ->assertDontSee('Add to Cart')
            ->assertDontSee('pincode')
            ;
    }

    public function test_product_list_shows_whatsapp_button(): void
    {
        $this->product();

        $this->assertStringContainsString('Order on WhatsApp', $this->getJson('/products/data')->json('html'));
    }

    public function test_sold_out_and_coming_soon_products_cannot_be_ordered(): void
    {
        $this->product(stock: 0);
        $this->get('/products/honey-garlic')->assertSee('Ask on WhatsApp')->assertDontSee(rawurlencode('I want to order'));

        Product::query()->update(['status' => 'coming_soon']);
        $this->get('/products/honey-garlic')->assertSee('Coming Soon')->assertDontSee('btn btn-whatsapp');
    }

    public function test_closed_pages_redirect_to_products(): void
    {
        foreach (['/cart', '/checkout', '/login', '/register', '/account', '/account/orders', '/checkout/thank-you/PG1'] as $path) {
            $this->get($path)->assertRedirect('/products');
        }

        $this->postJson('/cart/add')->assertStatus(405);
    }

    public function test_public_pages_load_without_cart_or_login_links(): void
    {
        foreach (['/', '/products', '/how-to-order', '/faq', '/contact', '/terms-and-conditions', '/refund-policy', '/privacy-policy', '/about-us', '/blogs'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('https://wa.me/918976453212', false)
                ->assertDontSeeText(['Checkout', 'checkout', 'Razorpay', 'Shiprocket', 'Add to Cart', 'Login', 'coupon', 'payment gateway'])
                ->assertDontSee(url('/cart') . '"', false)
                ->assertDontSee(url('/login') . '"', false);
        }

        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_can_change_the_number(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\AdminAuth::class);

        $this->postJson('/admin/settings/whatsapp', ['whatsapp_number' => '12345'])->assertStatus(422);
        $this->postJson('/admin/settings/whatsapp', ['whatsapp_number' => '+91 98765 43210'])->assertOk();

        $this->assertSame('919876543210', Setting::where('key', 'whatsapp_number')->value('value'));
    }

    public function test_admin_pages_work_without_payment_and_shipping_code(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\AdminAuth::class);
        $admin = new \App\Models\Admin();
        $admin->forceFill(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret', 'status' => 1, 'role' => 'super_admin'])->save();
        $this->actingAs($admin->fresh(), 'admin');

        $order = \App\Models\Order::forceCreate([
            'user_id' => \App\Models\User::factory()->create()->id,
            'order_number' => 'PG1',
            'subtotal' => 999,
            'total_amount' => 999,
            'payment_method' => 'cod',
            'customer_name' => 'Test Customer',
            'customer_mobile' => '9876543210',
            'shipping_address' => 'Mall Road',
            'shipping_city' => 'Shimla',
            'shipping_state' => 'Himachal Pradesh',
            'shipping_pincode' => '171001',
        ]);

        foreach (['dashboard', 'products', 'products/create', 'orders', 'orders/' . $order->id, 'customers', 'analytics', 'reviews', 'blogs', 'enquiries', 'settings', 'roles', 'seo'] as $page) {
            $this->get('/admin/' . $page)->assertOk()->assertDontSee('Coupons')->assertDontSee('Create Shiprocket');
        }
    }

    public function test_description_is_split_into_readable_blocks(): void
    {
        $blocks = \App\Support\ProductDescription::blocks(
            "PURUSHAM GOLD – PRE WORKOUT\n\nA long opening paragraph that explains what this product is for.\n"
            . "Why Purusham Gold?\n⚡ Energy Support\nHelps support energy levels.\n⸻\nKey Benefits\n* Supports stamina\n* Easy to use\n"
            . "Shilajit: Himalayan resin known for energy."
        );

        $this->assertSame(['paragraph', 'heading', 'points', 'heading', 'bullets', 'points'], array_column($blocks, 'type'));
        $this->assertSame('Energy Support', $blocks[2]['items'][0]['title']);
        $this->assertCount(2, $blocks[4]['items']);
    }

    public function test_product_page_shows_photos_only_in_the_slider(): void
    {
        $product = $this->product(['featured_image' => 'products/a.png']);
        $product->images()->create(['image' => 'products/b.png', 'sort_order' => 1]);
        $product->videos()->create(['video' => 'products/v.mp4', 'sort_order' => 1, 'status' => true]);

        $html = $this->get('/products/honey-garlic')->assertOk()->assertSee('data-bs-ride="carousel"', false)->getContent();

        $this->assertSame(1, substr_count($html, 'src="' . asset('storage/products/b.png') . '"') - substr_count($html, 'data-media-src="' . asset('storage/products/b.png') . '"'));
        $this->assertStringNotContainsString('<video', $html);
    }

    public function test_how_to_use_html_is_shown_as_plain_steps(): void
    {
        $this->assertSame(
            ['Take one spoon (5g–10g).', 'Drink with water & milk.', 'Recommended Routine: Once daily.'],
            \App\Support\ProductDescription::steps('<ul><li><strong>Step 1:</strong> Take one spoon (5g–10g).</li><li><strong>Step 2:</strong> Drink with water &amp; milk.</li><li><strong>Recommended Routine:</strong> Once daily.</li></ul>')
        );
    }

    public function test_contact_page_uses_the_number_from_admin_settings(): void
    {
        Setting::create(['key' => 'whatsapp_number', 'value' => '919876543210']);

        $this->get('/contact')
            ->assertSee('tel:+919876543210', false)
            ->assertSee('+91 98765 43210')
            ->assertDontSee('89764');
    }

    public function test_home_page_shows_active_products_only(): void
    {
        $this->product(['featured_image' => 'products/a.png', 'description' => "Key Ingredients:\nShilajit: Himalayan resin known for energy."]);

        $this->get('/')->assertOk()
            ->assertSee('Honey &amp; Garlic Blend', false)
            ->assertSee('storage/products/a.png')
            ->assertSee('Himalayan resin known for energy.');

        Product::query()->update(['status' => 'inactive']);
        $this->get('/')->assertOk()->assertDontSee('Honey &amp; Garlic Blend', false);
    }

    public function test_shop_shows_products_without_waiting_for_a_second_request(): void
    {
        $this->product();

        $this->get('/products')->assertOk()->assertSee('Honey &amp; Garlic Blend', false)->assertDontSee('id="productSearch"', false);
        $this->get('/products?search=nothing')->assertOk()->assertSee('No products found')->assertSee('id="productSearch"', false);
    }

    public function test_english_is_default_and_visitors_can_switch_to_hindi(): void
    {
        $this->product(['description' => "What's Inside (Key Ingredients):\nAmla: Rich in natural vitamin C and antioxidants for daily immunity."]);

        $this->get('/')->assertSee('<html lang="en">', false)->assertSee('Our products')->assertDontSee('id="headerSearchPanel"', false);

        $this->from('/contact')->get('/language/hi')->assertRedirect('/contact')->assertCookie('site_language', 'hi');
        $this->from('https://other.example/page')->get('/language/hi')->assertRedirect(url('/page'));
        $this->get('/language/fr')->assertNotFound();

        $pages = ['/', '/products', '/products/honey-garlic', '/about-us', '/contact', '/faq', '/how-to-order', '/campaign', '/blogs', '/refund-policy', '/terms-and-conditions', '/privacy-policy', '/verify/ABC123'];

        foreach ($pages as $page) {
            $this->withCookie('site_language', 'hi')->get($page)
                ->assertOk()
                ->assertSee('<html lang="hi">', false)
                ->assertSee('हमारे बारे में');
        }

        $this->withCookie('site_language', 'hi')->get('/')->assertSee('आँवला')->assertDontSee('Our products');
        $this->withCookie('site_language', 'hi')->get('/no-such-page')->assertNotFound()->assertSee('पेज नहीं मिला');
        $this->withCookie('site_language', 'hi')->get('/admin/login')->assertSee('Welcome back');
    }
}
