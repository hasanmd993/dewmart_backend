<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\FlashSale;
use App\Models\FlashSaleItem;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DewMartSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedSettings();
            $this->cleanPreviousCatalog();
            $this->seedBanners();
            $categories = $this->seedCategories();
            $brands = $this->seedBrands();
            $this->seedProductsAndDeals($categories, $brands);
            $this->seedBlogs();
            $this->seedPages();
            $this->seedCoupons();
        });
    }

    private function seedSettings(): void
    {
        $settings = [
            'store_name' => 'Dew Mart BD',
            'general.store_name' => 'Dew Mart BD',
            'general.store_tagline' => 'Authentic Beauty & Skincare',
            'store_email' => 'support@dewmartbd.com',
            'contact.email' => 'support@dewmartbd.com',
            'store_phone' => '+880-1700-000000',
            'contact.phone' => '+880-1700-000000',
            'contact.address' => 'House 12, Road 5, Dhanmondi, Dhaka-1205, Bangladesh',
            'currency_symbol' => '৳',
            'currency_code' => 'BDT',
            'localization.currency_symbol' => '৳',
            'localization.currency' => 'BDT',
            'marketing.announcement_text' => '100% Authentic Beauty & Skincare • Free Delivery Over ৳1,000!',
            'free_shipping_threshold' => 1000.00,
            'shipping.free_shipping_threshold' => 1000.00,
            'default_shipping_fee' => 100.00,
            'shipping.default_fee' => 100.00,
            'tax_rate_percentage' => 0.00,
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val);
        }
    }

    private function cleanPreviousCatalog(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        FlashSaleItem::query()->delete();
        FlashSale::query()->delete();
        ProductVariant::query()->delete();
        Product::query()->delete();
        Category::query()->delete();
        Brand::query()->delete();
        Banner::query()->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function seedBanners(): void
    {
        Banner::create([
            'title' => 'Glow Season Is Here',
            'subtitle' => '100% Authentic Skincare & K-Beauty Delivered Across Bangladesh',
            'badge_text' => 'Dew Mart BD • 100% Authentic',
            'image_url' => '',
            'link_url' => '/new-in',
            'button_text' => 'Shop Skincare',
            'placement' => 'hero_slider',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Flash Beauty Deals',
            'subtitle' => 'Up to 40% off serums, sunscreens, lip tints & daily essentials',
            'badge_text' => 'Limited Offer',
            'image_url' => '',
            'link_url' => '/best-deals',
            'button_text' => 'Grab Deals',
            'placement' => 'hero_slider',
            'sort_order' => 2,
            'is_active' => true,
        ]);
    }

    private function seedCategories(): array
    {
        $tree = [
            'Skincare' => ['Cleansers', 'Serums & Actives', 'Moisturizers'],
            'Makeup' => ['Lips & Tints', 'Face & Foundation', 'Eyes & Mascara'],
            'Haircare' => ['Shampoo & Conditioner', 'Hair Oils & Serums'],
            'Sunscreen & SPF' => [],
            'Toners & Mists' => [],
            'Facial Masks' => [],
            'Body & Bath' => [],
            'Fragrance' => [],
            'Lip Care' => [],
            'Mom & Baby' => [],
        ];

        $map = [];
        $order = 1;

        foreach ($tree as $parentName => $children) {
            $parent = Category::create([
                'name' => $parentName,
                'slug' => Str::slug($parentName),
                'description' => "Authentic {$parentName} products at Dew Mart BD",
                'is_active' => true,
                'sort_order' => $order++,
            ]);
            $map[$parentName] = $parent;

            $childOrder = 1;
            foreach ($children as $childName) {
                $child = Category::create([
                    'name' => $childName,
                    'slug' => Str::slug($childName),
                    'parent_id' => $parent->id,
                    'description' => "Shop {$childName} at Dew Mart BD",
                    'is_active' => true,
                    'sort_order' => $childOrder++,
                ]);
                $map[$childName] = $child;
            }
        }

        return $map;
    }

    private function seedBrands(): array
    {
        $names = [
            'COSRX',
            'CeraVe',
            'Beauty of Joseon',
            'The Ordinary',
            'Maybelline',
            'Garnier',
            'Simple',
            'Neutrogena',
            'Some By Mi',
            'Nivea',
        ];

        $map = [];
        foreach ($names as $name) {
            $map[$name] = Brand::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'is_active' => true,
            ]);
        }

        return $map;
    }

    private function seedProductsAndDeals(array $categories, array $brands): void
    {
        $items = [
            [
                'name' => 'COSRX Advanced Snail 96 Mucin Power Essence 100ml',
                'cat' => 'Serums & Actives',
                'brand' => 'COSRX',
                'price' => 1350,
                'compare_price' => 1750,
                'badge_label' => 'Bestseller',
                'is_hot' => true,
                'is_featured' => true,
                'rating_avg' => 4.9,
                'rating_count' => 142,
            ],
            [
                'name' => 'Beauty of Joseon Relief Sun: Rice + Probiotics SPF50+ 50ml',
                'cat' => 'Sunscreen & SPF',
                'brand' => 'Beauty of Joseon',
                'price' => 1190,
                'compare_price' => 1500,
                'badge_label' => 'Hot Deal',
                'is_hot' => true,
                'is_trending' => true,
                'rating_avg' => 4.9,
                'rating_count' => 98,
            ],
            [
                'name' => 'CeraVe Foaming Facial Cleanser 236ml',
                'cat' => 'Cleansers',
                'brand' => 'CeraVe',
                'price' => 1650,
                'compare_price' => 2050,
                'badge_label' => 'Authentic',
                'is_hot' => true,
                'is_featured' => true,
                'rating_avg' => 4.8,
                'rating_count' => 76,
            ],
            [
                'name' => 'The Ordinary Niacinamide 10% + Zinc 1% 30ml',
                'cat' => 'Serums & Actives',
                'brand' => 'The Ordinary',
                'price' => 990,
                'compare_price' => 1290,
                'badge_label' => 'Top Rated',
                'is_hot' => true,
                'is_trending' => true,
                'rating_avg' => 4.7,
                'rating_count' => 115,
            ],
            [
                'name' => 'COSRX Low pH Good Morning Gel Cleanser 150ml',
                'cat' => 'Cleansers',
                'brand' => 'COSRX',
                'price' => 950,
                'compare_price' => 1150,
                'badge_label' => 'New',
                'is_hot' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.8,
                'rating_count' => 64,
            ],
            [
                'name' => 'Some By Mi AHA BHA PHA 30 Days Miracle Toner 150ml',
                'cat' => 'Skincare',
                'brand' => 'Some By Mi',
                'price' => 1390,
                'compare_price' => 1690,
                'badge_label' => 'New',
                'is_hot' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.6,
                'rating_count' => 53,
            ],
            [
                'name' => 'Maybelline SuperStay Matte Ink Liquid Lipstick',
                'cat' => 'Lips & Tints',
                'brand' => 'Maybelline',
                'price' => 750,
                'compare_price' => 950,
                'badge_label' => 'Hot Deal',
                'is_hot' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.7,
                'rating_count' => 89,
            ],
            [
                'name' => 'Maybelline Fit Me Matte + Poreless Liquid Foundation',
                'cat' => 'Face & Foundation',
                'brand' => 'Maybelline',
                'price' => 890,
                'compare_price' => 1100,
                'badge_label' => 'Trending',
                'is_hot' => true,
                'is_trending' => true,
                'is_featured' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.6,
                'rating_count' => 61,
            ],
            [
                'name' => 'Garnier Bright Complete Vitamin C Booster Serum 30ml',
                'cat' => 'Serums & Actives',
                'brand' => 'Garnier',
                'price' => 590,
                'compare_price' => 750,
                'badge_label' => 'Value Pick',
                'is_hot' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.5,
                'rating_count' => 47,
            ],
            [
                'name' => 'Simple Kind to Skin Refreshing Facial Wash 150ml',
                'cat' => 'Cleansers',
                'brand' => 'Simple',
                'price' => 520,
                'compare_price' => 680,
                'badge_label' => 'Sensitive',
                'is_hot' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.8,
                'rating_count' => 92,
            ],
            [
                'name' => 'Neutrogena Hydro Boost Water Gel Moisturizer 50g',
                'cat' => 'Moisturizers',
                'brand' => 'Neutrogena',
                'price' => 1290,
                'compare_price' => 1600,
                'badge_label' => 'Bestseller',
                'is_hot' => true,
                'is_featured' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.8,
                'rating_count' => 68,
            ],
            [
                'name' => 'Nivea Soft Light Moisturizing Cream 200ml',
                'cat' => 'Body & Bath',
                'brand' => 'Nivea',
                'price' => 480,
                'compare_price' => 600,
                'badge_label' => 'Everyday',
                'is_new_arrival' => true,
                'rating_avg' => 4.6,
                'rating_count' => 38,
            ],
            [
                'name' => 'COSRX Salicylic Acid Daily Gentle Cleanser 150ml',
                'cat' => 'Cleansers',
                'brand' => 'COSRX',
                'price' => 980,
                'compare_price' => 1250,
                'badge_label' => 'Acne Care',
                'is_hot' => true,
                'is_new_arrival' => true,
                'rating_avg' => 4.7,
                'rating_count' => 54,
            ],
            [
                'name' => 'The Ordinary Hyaluronic Acid 2% + B5 30ml',
                'cat' => 'Serums & Actives',
                'brand' => 'The Ordinary',
                'price' => 1120,
                'compare_price' => 1400,
                'badge_label' => 'Hydrating',
                'is_new_arrival' => true,
                'is_trending' => true,
                'rating_avg' => 4.8,
                'rating_count' => 77,
            ],
        ];

        $flashSale = FlashSale::create([
            'title' => 'Dew Mart Flash Beauty Deals',
            'slug' => 'dew-mart-flash-beauty-deals',
            'description' => 'Limited-time discounts on authentic skincare & makeup favorites.',
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDays(7),
            'is_active' => true,
        ]);

        foreach ($items as $idx => $item) {
            $product = Product::create([
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'sku' => 'DMBD-' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT),
                'category_id' => $categories[$item['cat']]->id,
                'brand_id' => $brands[$item['brand']]->id,
                'price' => $item['price'],
                'compare_price' => $item['compare_price'],
                'stock_quantity' => 50,
                'status' => 'published',
                'badge_label' => $item['badge_label'],
                'is_hot' => $item['is_hot'] ?? false,
                'is_new_arrival' => $item['is_new_arrival'] ?? false,
                'is_trending' => $item['is_trending'] ?? false,
                'is_featured' => $item['is_featured'] ?? false,
                'rating_avg' => $item['rating_avg'],
                'rating_count' => $item['rating_count'],
                'short_description' => "100% authentic {$item['brand']} product available at Dew Mart BD.",
                'description' => "Sourced directly from authorized {$item['brand']} distributors. Safe, sealed, and delivered nationwide by Dew Mart BD.",
            ]);

            if ($item['is_hot'] ?? false) {
                $discountPct = $item['compare_price'] > $item['price']
                    ? round((($item['compare_price'] - $item['price']) / $item['compare_price']) * 100)
                    : 0;
                FlashSaleItem::create([
                    'flash_sale_id' => $flashSale->id,
                    'product_id' => $product->id,
                    'flash_price' => $item['price'],
                    'discount_percentage' => $discountPct,
                ]);
            }

            // Seed realistic beauty variants (volumes / shades) for key items
            $variantMap = [
                'COSRX Advanced Snail 96 Mucin Power Essence 100ml' => [
                    ['label' => '100ml (Full Size)', 'price' => 1350, 'compare' => 1750, 'stock' => 35],
                    ['label' => '30ml (Travel Size)', 'price' => 590, 'compare' => 750, 'stock' => 20],
                ],
                'The Ordinary Niacinamide 10% + Zinc 1% 30ml' => [
                    ['label' => '30ml', 'price' => 990, 'compare' => 1290, 'stock' => 45],
                    ['label' => '60ml (Supersize)', 'price' => 1750, 'compare' => 2200, 'stock' => 18],
                ],
                'Maybelline SuperStay Matte Ink Liquid Lipstick' => [
                    ['label' => '15 Lover', 'price' => 750, 'compare' => 950, 'stock' => 20],
                    ['label' => '65 Seductress', 'price' => 750, 'compare' => 950, 'stock' => 25],
                    ['label' => '115 Founder', 'price' => 750, 'compare' => 950, 'stock' => 15],
                ],
                'Maybelline Fit Me Matte + Poreless Liquid Foundation' => [
                    ['label' => '115 Ivory', 'price' => 890, 'compare' => 1100, 'stock' => 15],
                    ['label' => '128 Warm Nude', 'price' => 890, 'compare' => 1100, 'stock' => 22],
                    ['label' => '220 Natural Beige', 'price' => 890, 'compare' => 1100, 'stock' => 18],
                ],
            ];

            if (isset($variantMap[$item['name']])) {
                $product->update(['has_variants' => true]);
                foreach ($variantMap[$item['name']] as $vIdx => $v) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $product->sku . '-V' . ($vIdx + 1),
                        'price' => $v['price'],
                        'compare_price' => $v['compare'],
                        'stock_quantity' => $v['stock'],
                        'option_values' => ['size' => $v['label']],
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    private function seedBlogs(): void
    {
        $posts = [
            [
                'title' => '5-Step Glass Skin Morning Routine for Humid Bangladesh Weather',
                'slug' => 'glass-skin-morning-routine',
                'excerpt' => 'Layer lightweight hydrating toners, niacinamide, and non-greasy SPF 50+ without feeling sticky.',
                'content' => '<p>Humid weather calls for lightweight hydration. Start with a gentle pH-balanced cleanser, follow with snail mucin or niacinamide, and seal with a zero-white-cast SPF 50+ sunscreen.</p>',
                'category' => 'Skincare Guide',
                'author_name' => 'Dew Mart Beauty Desk',
                'read_time_minutes' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'How to Choose the Right Sunscreen for Oily & Acne-Prone Skin',
                'slug' => 'choose-sunscreen-oily-skin',
                'excerpt' => 'Gel vs. fluid vs. mineral formulas—find the zero-white-cast sunscreen that works under makeup.',
                'content' => '<p>Look for non-comedogenic, broad-spectrum SPF 50+ PA++++ sunscreens with lightweight chemical or hybrid filters that absorb cleanly in seconds.</p>',
                'category' => 'Expert Tips',
                'author_name' => 'Dew Mart Beauty Desk',
                'read_time_minutes' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'How to Spot 100% Authentic Skincare & Cosmetics in BD',
                'slug' => 'spot-authentic-skincare-bd',
                'excerpt' => 'Batch codes, seal checks, and why authorized sourcing at Dew Mart BD protects your skin barrier.',
                'content' => '<p>Always verify batch codes, packaging print sharpness, and buy from authorized sellers like Dew Mart BD to avoid counterfeit skincare.</p>',
                'category' => 'Authenticity',
                'author_name' => 'Dew Mart Beauty Desk',
                'read_time_minutes' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(8),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'About Dew Mart BD',
                'content' => '<p><strong>Dew Mart BD</strong> is your trusted destination for 100% authentic Korean, international, and dermatologist-approved skincare, makeup, and personal care products in Bangladesh.</p><p>Every product is sourced directly from authorized distributors and delivered safely across all 64 districts with Cash on Delivery, bKash, and Nagad support.</p>',
                'meta_title' => 'About Us — Dew Mart BD',
                'meta_description' => 'Learn about Dew Mart BD — 100% authentic beauty and skincare in Bangladesh.',
                'is_published' => true,
            ],
            [
                'slug' => 'faq',
                'title' => 'Frequently Asked Questions',
                'content' => '<h3>Are all products 100% authentic?</h3><p>Yes. Every item at Dew Mart BD is sourced directly from authorized brand distributors with verifiable batch codes.</p><h3>How fast is delivery?</h3><p>Inside Dhaka orders arrive within 24–48 hours. Nationwide delivery across all 64 districts takes 2–4 business days.</p>',
                'meta_title' => 'FAQ — Dew Mart BD',
                'meta_description' => 'Answers to common questions about authenticity, delivery, and payments at Dew Mart BD.',
                'is_published' => true,
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'content' => '<p>Dew Mart BD respects your privacy and protects your contact, shipping, and order details. We never sell or share customer data with unauthorized third parties.</p>',
                'meta_title' => 'Privacy Policy — Dew Mart BD',
                'meta_description' => 'Privacy policy for Dew Mart BD customers.',
                'is_published' => true,
            ],
            [
                'slug' => 'terms',
                'title' => 'Terms & Conditions',
                'content' => '<p>By placing an order on Dew Mart BD, you agree to provide accurate delivery information and follow our standard return and authenticity verification guidelines.</p>',
                'meta_title' => 'Terms & Conditions — Dew Mart BD',
                'meta_description' => 'Terms and conditions for shopping at Dew Mart BD.',
                'is_published' => true,
            ],
            [
                'slug' => 'shipping-returns',
                'title' => 'Shipping & Returns Policy',
                'content' => '<p>Enjoy free nationwide delivery on orders over ৳1,000. Unopened, sealed products in original packaging may be returned or exchanged within 7 days of delivery.</p>',
                'meta_title' => 'Shipping & Returns — Dew Mart BD',
                'meta_description' => 'Delivery timelines and 7-day return policy at Dew Mart BD.',
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }

    private function seedCoupons(): void
    {
        $coupons = [
            [
                'code' => 'DEW100',
                'description' => '৳100 instant discount on orders over ৳1,000',
                'type' => 'fixed_cart',
                'value' => 100,
                'min_spend' => 1000,
                'max_discount' => 100,
                'usage_limit_total' => 500,
                'usage_limit_per_customer' => 2,
                'is_active' => true,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(6),
            ],
            [
                'code' => 'WELCOME10',
                'description' => '10% off your order (up to ৳300)',
                'type' => 'percentage',
                'value' => 10,
                'min_spend' => 500,
                'max_discount' => 300,
                'usage_limit_total' => 1000,
                'usage_limit_per_customer' => 1,
                'is_active' => true,
                'starts_at' => now()->subDay(),
                'expires_at' => now()->addMonths(6),
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }
    }
}
