<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Real client projects. Images live in public/assets/images/portfolio/projects.
        $items = [
            [
                'title' => 'WhiteFirms.org',
                'slug' => 'whitefirms-business-directory',
                'category' => 'web',
                'type' => 'Web Platform',
                'type_color' => 'green',
                'subtitle' => 'Business Discovery Platform',
                'description' => 'A business directory where people find verified firms across 97+ categories and compare them on real client reviews.',
                'technology' => 'Laravel Development',
                'image' => 'assets/images/portfolio/projects/whitefirms.webp',
                'link' => 'https://whitefirms.org',
                'features' => ['Verified Listings', 'Reviews', 'Smart Search', 'Multi-language'],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Knedliky',
                'slug' => 'knedliky-czech-slovak-food-store',
                'category' => 'shopify',
                'type' => 'Shopify Store',
                'type_color' => 'blue',
                'subtitle' => 'UK Online Grocery Store',
                'description' => 'A Shopify store delivering authentic Czech & Slovak groceries, drinks and sweets across the UK.',
                'technology' => 'Shopify Development',
                'image' => 'assets/images/portfolio/projects/knedliky.webp',
                'link' => 'https://knedliky.co.uk/',
                'features' => ['Shopify', 'UK Delivery', 'Product Search', 'Wishlist'],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Village Family Dentistry',
                'slug' => 'village-family-dentistry',
                'category' => 'web',
                'type' => 'Website Design',
                'type_color' => 'green',
                'subtitle' => 'Dental Clinic · Glen Allen, USA',
                'description' => 'A patient-friendly website for a family dental practice in Virginia, built to turn local searches into booked appointments.',
                'technology' => 'WordPress + Elementor',
                'image' => 'assets/images/portfolio/projects/vfdentist.webp',
                'link' => 'https://vfdentist.com/',
                'features' => ['Appointment CTAs', 'Local SEO', 'Click-to-Call', 'Mobile First'],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Sangharsh Life Care',
                'slug' => 'sangharsh-life-care',
                'category' => 'web',
                'type' => 'Corporate Website',
                'type_color' => 'blue',
                'subtitle' => 'Pharmaceutical Company · Ahmedabad',
                'description' => 'A corporate website presenting an international pharma company\'s manufacturing, export services and product range.',
                'technology' => 'WordPress Development',
                'image' => 'assets/images/portfolio/projects/sangharsh.webp',
                'link' => 'http://www.sangharshlifecare.com/',
                'features' => ['Product Catalogue', 'Export Focus', 'WhatsApp Chat', 'Responsive'],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Mohammad & Saba Real Estate',
                'slug' => 'mohammad-saba-real-estate-presentation',
                'category' => 'marketing',
                'type' => 'Branding',
                'type_color' => 'green',
                'subtitle' => 'Company Profile · Dubai, UAE',
                'description' => 'An elegant 11-slide company profile for a Dubai real estate firm: services, coverage, partners and founders.',
                'technology' => 'Presentation Design',
                'image' => 'assets/images/portfolio/projects/mohammad-saba-real-estate.webp',
                'link' => null,
                'features' => ['Company Profile', 'Brand Design', '11 Slides', 'UAE Real Estate'],
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $data) {
            Portfolio::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // Hide the old placeholder projects (stock photos), now that real work is listed
        Portfolio::whereIn('slug', [
            'finance-business-platform', 'fashion-shopify-store', 'organic-traffic-growth',
            'startup-brand-identity', 'lead-generation-campaign', 'custom-business-dashboard',
            'medical-clinic-portal', 'electronics-shopify-store', 'restaurant-seo-campaign',
        ])->update(['is_active' => false]);
    }
}
