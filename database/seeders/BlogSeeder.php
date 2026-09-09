<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Blog Categories
        |--------------------------------------------------------------------------
        */

        $categories = [];

        $categoryData = [
            [
                'name' => "Men's Wellness",
                'slug' => 'mens-wellness',
            ],
            [
                'name' => 'Shilajit',
                'slug' => 'shilajit',
            ],
            [
                'name' => 'Wellness Tips',
                'slug' => 'wellness-tips',
            ],
        ];

        foreach ($categoryData as $category) {
            $categories[$category['slug']] = BlogCategory::updateOrCreate(
                [
                    'slug' => $category['slug'],
                ],
                [
                    'name' => $category['name'],
                    'status' => 1,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Blog 1
        |--------------------------------------------------------------------------
        */

        Blog::updateOrCreate(
            [
                'slug' => 'shilajit-for-everyday-wellness-daily-routine',
            ],
            [
                'blog_category_id' => $categories['shilajit']->id,

                'title' => 'Shilajit for Everyday Wellness: How to Build a Simple Daily Routine',

                'featured_image' => null,

                'excerpt' => 'Learn how Shilajit can fit into a simple daily wellness routine, what to consider when choosing a quality product, and how consistency can support a more mindful approach to everyday vitality.',

                'content' => <<<'HTML'
<p>Modern routines can make it difficult to maintain simple wellness habits. Long working hours, busy schedules and inconsistent routines often leave little time for mindful self-care. This is where a simple and consistent daily wellness routine can make a difference.</p>

<p>Shilajit has traditionally been used as part of wellness practices in the Himalayan region and is now increasingly discussed as an ingredient in modern herbal wellness products. Instead of looking at one ingredient as a shortcut, it is more useful to think about Shilajit as one part of a balanced lifestyle.</p>

<h2>What Is Shilajit?</h2>

<p>Shilajit is a naturally occurring mineral-rich substance found in mountainous regions. It develops over long periods through the gradual transformation of plant material and other organic matter.</p>

<p>Because its natural composition can vary, the quality and sourcing of a Shilajit product are important considerations when choosing one for everyday wellness.</p>

<h2>Why Is Shilajit Popular in Modern Wellness?</h2>

<p>Interest in Shilajit has grown because people are increasingly looking for traditional ingredients that can fit into modern lifestyle routines.</p>

<p>Rather than viewing wellness through a single ingredient, a better approach is to combine thoughtful nutrition, regular movement, adequate rest and consistent daily habits.</p>

<h2>How to Create a Simple Shilajit Routine</h2>

<h3>1. Choose a Product From a Reliable Source</h3>

<p>Start by checking the product information, ingredient details, serving guidance and authenticity information. Clear product information can help you make a more informed purchase.</p>

<p>You can explore the <a href="/products">Purusham Gold product collection</a> to learn more about our herbal wellness blend.</p>

<h3>2. Follow the Recommended Serving</h3>

<p>More is not necessarily better when it comes to wellness products. Always follow the serving instructions provided with the product and avoid exceeding the recommended amount.</p>

<h3>3. Make Consistency the Priority</h3>

<p>A wellness routine works best when it becomes easy to maintain. Choose a time that naturally fits into your day and build the habit around your existing routine.</p>

<h3>4. Support Your Routine With Healthy Habits</h3>

<p>A wellness product should complement, rather than replace, everyday healthy habits. Regular physical activity, balanced meals, hydration and adequate sleep are all important parts of a sensible lifestyle.</p>

<h2>What Should You Look For in a Quality Herbal Blend?</h2>

<ul>
    <li>Clear ingredient information</li>
    <li>Transparent product details</li>
    <li>Proper packaging and labeling</li>
    <li>Authenticity verification where available</li>
    <li>Clear serving instructions</li>
    <li>A reliable source and customer support</li>
</ul>

<p>If you want to learn more about product authenticity, visit our <a href="/faq">Frequently Asked Questions</a> page.</p>

<h2>Shilajit and a Balanced Lifestyle</h2>

<p>The most practical way to approach herbal wellness is to keep expectations realistic. A single ingredient cannot replace good nutrition, physical activity, sleep or professional advice when it is needed.</p>

<p>Think of your daily routine as a complete picture. A thoughtfully selected herbal blend can be one small part of that picture.</p>

<h2>Final Thoughts</h2>

<p>Building a wellness routine does not need to be complicated. Choose products carefully, follow their recommended usage and focus on habits that you can maintain consistently.</p>

<p>For more information about Purusham Gold and our approach to herbal wellness, visit our <a href="/about">About Us</a> page or explore our <a href="/products">products</a>.</p>

<p><strong>Important:</strong> This article is for general wellness information only and is not intended to diagnose, treat, cure or prevent any disease. Always follow the product label and seek appropriate professional advice when needed.</p>
HTML,

                'meta_title' => 'Shilajit for Everyday Wellness | Daily Routine Guide',

                'meta_description' => 'Explore how Shilajit can fit into a simple daily wellness routine, what to look for in a quality blend, and practical tips for consistent use.',

                'meta_keywords' => 'shilajit, shilajit wellness, daily wellness routine, shilajit routine, mens wellness, herbal wellness',

                'og_title' => 'Shilajit for Everyday Wellness: Daily Routine Guide',

                'og_description' => 'A practical guide to building a simple wellness routine with Shilajit and healthy everyday habits.',

                'og_image' => null,

                'canonical_url' => '/blogs/shilajit-for-everyday-wellness-daily-routine',

                'robots' => 'index,follow',

                'status' => 1,

                'published_at' => Carbon::now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Blog 2
        |--------------------------------------------------------------------------
        */

        Blog::updateOrCreate(
            [
                'slug' => 'daily-wellness-routine-for-modern-men',
            ],
            [
                'blog_category_id' => $categories['mens-wellness']->id,

                'title' => 'A Practical Daily Wellness Routine for Modern Men',

                'featured_image' => null,

                'excerpt' => 'A practical guide to building a sustainable daily wellness routine for modern men, covering movement, nutrition, hydration, sleep and mindful herbal wellness habits.',

                'content' => <<<'HTML'
<p>A busy lifestyle can make wellness feel complicated. Work, travel, family responsibilities and digital distractions can quickly push healthy habits to the bottom of the list.</p>

<p>The good news is that a useful wellness routine does not have to be complicated. For most people, the most practical approach is to focus on a few simple habits and repeat them consistently.</p>

<h2>Start Your Day With a Simple Routine</h2>

<p>The first part of your day can influence how organised the rest of the day feels. Instead of immediately reaching for your phone, start with a few basic habits.</p>

<ul>
    <li>Drink enough water</li>
    <li>Spend a few minutes moving or stretching</li>
    <li>Eat a balanced breakfast when appropriate for your routine</li>
    <li>Plan the most important tasks of your day</li>
</ul>

<h2>Make Movement Part of Everyday Life</h2>

<p>Exercise does not always have to mean spending hours in a gym. Walking, strength training, cycling, sports and simple mobility exercises can all become part of an active lifestyle.</p>

<p>The important factor is finding movement that you can realistically maintain.</p>

<h2>Pay Attention to Nutrition</h2>

<p>Your everyday food choices are an important part of your overall lifestyle. Aim for variety and include nutrient-rich foods such as vegetables, fruits, whole grains, quality protein sources and healthy fats according to your dietary preferences.</p>

<p>A herbal wellness product should complement a balanced lifestyle rather than replace nutritious food.</p>

<h2>Do Not Ignore Hydration</h2>

<p>Hydration is one of the easiest wellness habits to overlook. Keep water available throughout the day and adjust your intake according to your activity, environment and individual needs.</p>

<h2>Build a Better Evening Routine</h2>

<p>A consistent evening routine can help create a clear separation between work and personal time.</p>

<p>Consider reducing unnecessary screen time before bed, keeping a regular sleep schedule and creating a calm environment that allows you to wind down.</p>

<h2>Where Can Herbal Wellness Fit In?</h2>

<p>Some people prefer incorporating traditional herbal ingredients into their daily routines. If you choose to do so, focus on product transparency, clear serving instructions and reliable sourcing.</p>

<p>Purusham Gold is positioned as a premium herbal wellness blend made for modern men. You can <a href="/products">explore the product details here</a> before making a purchase.</p>

<h2>Consistency Beats Complexity</h2>

<p>One of the biggest mistakes people make with wellness is trying to change everything at once. A simpler approach is to choose two or three habits and make them part of your regular schedule.</p>

<ol>
    <li>Move your body every day.</li>
    <li>Pay attention to the quality of your meals.</li>
    <li>Stay hydrated.</li>
    <li>Maintain a consistent sleep routine.</li>
    <li>Make time to disconnect and relax.</li>
</ol>

<h2>Create a Routine You Can Actually Maintain</h2>

<p>Your wellness routine should work with your lifestyle. A routine that looks perfect on paper but is impossible to maintain will not be useful in the long term.</p>

<p>Start small, make realistic choices and gradually improve your habits.</p>

<h2>Final Thoughts</h2>

<p>Men's wellness is not about chasing a perfect lifestyle. It is about building better everyday habits and maintaining them consistently.</p>

<p>For more practical information, explore the <a href="/blogs">Purusham Gold wellness articles</a> and learn more about our approach on the <a href="/about">About Us</a> page.</p>

<p><strong>Important:</strong> This content is for general wellness and educational purposes only. It does not provide medical advice and is not intended to diagnose, treat, cure or prevent any disease.</p>
HTML,

                'meta_title' => 'Daily Wellness Routine for Men | Practical Wellness Guide',

                'meta_description' => 'Discover simple daily wellness habits for modern men, including movement, nutrition, hydration, sleep and mindful herbal wellness.',

                'meta_keywords' => 'mens wellness, mens daily routine, wellness routine for men, daily wellness habits, herbal wellness, healthy lifestyle',

                'og_title' => 'A Practical Daily Wellness Routine for Modern Men',

                'og_description' => 'Simple and realistic wellness habits for modern men.',

                'og_image' => null,

                'canonical_url' => '/blogs/daily-wellness-routine-for-modern-men',

                'robots' => 'index,follow',

                'status' => 1,

                'published_at' => Carbon::now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Blog 3
        |--------------------------------------------------------------------------
        */

        Blog::updateOrCreate(
            [
                'slug' => 'how-to-choose-quality-herbal-wellness-product',
            ],
            [
                'blog_category_id' => $categories['wellness-tips']->id,

                'title' => 'How to Choose a Quality Herbal Wellness Product: 7 Things to Check',

                'featured_image' => null,

                'excerpt' => 'Shopping for a herbal wellness product? Learn seven practical things to check, from ingredient transparency and serving information to packaging and authenticity.',

                'content' => <<<'HTML'
<p>The growing interest in herbal wellness has created more choices for customers. With so many products available online, knowing what to check before purchasing can make the shopping experience much easier.</p>

<p>A premium-looking package alone should not be the deciding factor. Customers should look at the product information, ingredients, labeling and authenticity before making a purchase.</p>

<h2>1. Check the Ingredient List</h2>

<p>A trustworthy product should clearly communicate what it contains. Look for an easy-to-understand ingredient list and avoid products where important product information is difficult to find.</p>

<p>If you are interested in a specific ingredient, research its traditional use and understand the product's actual labeling rather than relying only on marketing claims.</p>

<h2>2. Look for Clear Serving Information</h2>

<p>The product should provide clear information about how it is intended to be used. Follow the serving instructions provided by the manufacturer and do not assume that a larger amount provides better results.</p>

<h2>3. Examine the Packaging</h2>

<p>Packaging should provide useful information rather than simply looking premium. Check the product name, batch information, dates, manufacturer or marketer details and other applicable labeling information.</p>

<h2>4. Check Authenticity Information</h2>

<p>Authenticity is particularly important when buying premium products online. If a brand provides an authenticity verification method, understand how it works before purchasing.</p>

<p>Purusham Gold provides product authenticity information to help customers verify their purchase. Visit our <a href="/faq">FAQ page</a> for more information about product verification.</p>

<h2>5. Understand What the Product Claims</h2>

<p>Be careful with products that make unrealistic promises. Responsible wellness communication should provide useful product information without presenting a product as a guaranteed solution for health conditions.</p>

<p>A good rule is simple: if a claim sounds too good to be true, look for more information before purchasing.</p>

<h2>6. Check Where You Are Buying From</h2>

<p>The seller matters. Purchasing directly from the brand's official website can make it easier to access genuine product information, customer support and order-related assistance.</p>

<p>You can visit the <a href="/products">official Purusham Gold product collection</a> to view our current products.</p>

<h2>7. Look at the Overall Customer Experience</h2>

<p>A reliable online store should make basic information easy to find. This includes product details, contact information, shipping information, payment options, returns or refund policies and frequently asked questions.</p>

<p>Before purchasing, you can also review our <a href="/contact">Contact page</a> if you need assistance.</p>

<h2>Why Product Transparency Matters</h2>

<p>Transparency helps customers make informed choices. Instead of relying only on large marketing statements, look for brands that provide clear product details and straightforward customer information.</p>

<h2>A Simple Checklist Before You Buy</h2>

<ul>
    <li>Is the ingredient information clearly provided?</li>
    <li>Are serving instructions available?</li>
    <li>Is the packaging information clear?</li>
    <li>Can the product's authenticity be verified?</li>
    <li>Does the brand avoid unrealistic promises?</li>
    <li>Is there accessible customer support?</li>
    <li>Are shipping and refund policies clearly available?</li>
</ul>

<h2>Final Thoughts</h2>

<p>Choosing a herbal wellness product does not have to be difficult. Take a few minutes to check the ingredients, labeling, serving information, authenticity and seller details before placing an order.</p>

<p>At Purusham Gold, our goal is to make premium herbal wellness part of a modern buying experience with clear product information and customer support.</p>

<p><a href="/products">Explore Purusham Gold Products →</a></p>

<p><strong>Important:</strong> This article is for general educational and wellness information only. It is not medical advice and does not claim to diagnose, treat, cure or prevent any disease.</p>
HTML,

                'meta_title' => 'How to Choose a Quality Herbal Wellness Product',

                'meta_description' => 'Learn 7 practical things to check before buying a herbal wellness product, including ingredients, labeling, authenticity, serving information and sourcing.',

                'meta_keywords' => 'herbal wellness products, how to choose herbal products, herbal supplement guide, product authenticity, mens wellness products, quality herbal blend',

                'og_title' => 'How to Choose a Quality Herbal Wellness Product',

                'og_description' => 'Seven practical things to check before buying a herbal wellness product.',

                'og_image' => null,

                'canonical_url' => '/blogs/how-to-choose-quality-herbal-wellness-product',

                'robots' => 'index,follow',

                'status' => 1,

                'published_at' => Carbon::now(),
            ]
        );
    }
}
