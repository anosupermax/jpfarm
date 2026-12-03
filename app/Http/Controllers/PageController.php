<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'farms' => array_slice($this->farmOfferings(), 0, 4),
            'team' => $this->team(),
            'stats' => $this->stats(),
            'values' => $this->values(),
            'galleryHighlights' => $this->galleryHighlights(),
        ]);
    }

    public function about(): View
    {
        return view('about', [
            'team' => $this->team(),
            'values' => $this->values(),
            'stats' => $this->stats(),
        ]);
    }

    public function farms(): View
    {
        return view('farms', [
            'farms' => $this->farmOfferings(),
            'practices' => $this->practices(),
            'stats' => $this->stats(),
        ]);
    }

    public function gallery(): View
    {
        return view('gallery', [
            'photos' => $this->galleryPhotos(),
            'categories' => $this->galleryCategories(),
        ]);
    }

    public function contact(): View
    {
        return view('contact', [
            'interests' => $this->contactInterests(),
            'manager' => $this->team()[2],
        ]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'interest' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for reaching out. Your message has been received and our farm team will get back to you shortly.');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function stats(): array
    {
        return [
            ['value' => 6, 'suffix' => '', 'label' => 'Crop value chains', 'detail' => 'Cocoa, cassava, yam, maize, rice & horticulture'],
            ['value' => 3, 'suffix' => '', 'label' => 'Livestock lines', 'detail' => 'Goats, sheep and pigs, raised with care'],
            ['value' => 100, 'suffix' => '%', 'label' => 'Nigerian grown', 'detail' => 'Rooted in Abuja, serving Nigeria'],
            ['value' => 1, 'suffix' => '', 'label' => 'Shared spirit', 'detail' => 'Ubuntu — I am because we are'],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function values(): array
    {
        return [
            [
                'title' => 'Ubuntu',
                'summary' => 'I am because we are. Every harvest is stronger when our farmers, workers and communities grow together.',
                'icon' => 'community',
            ],
            [
                'title' => 'Stewardship',
                'summary' => 'We care for the soil, water, animals and people entrusted to us — so the land keeps giving for generations.',
                'icon' => 'leaf',
            ],
            [
                'title' => 'Quality',
                'summary' => 'Careful agronomy, good animal welfare and proper post-harvest handling in every harvest we send to market.',
                'icon' => 'sparkle',
            ],
            [
                'title' => 'Integrity',
                'summary' => 'Fair dealing with outgrowers, dependable supply for buyers, and honesty at every step from farm to table.',
                'icon' => 'shield',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function farmOfferings(): array
    {
        return [
            [
                'id' => 'crops',
                'number' => '01',
                'title' => 'Crop Production',
                'kicker' => 'From the soil',
                'image' => 'assets/images/maize-field.jpg',
                'image_alt' => 'Healthy maize growing in rows under an open sky',
                'contact_interest' => 'Fresh produce supply',
                'summary' => 'Cocoa, cassava, yam, maize, rice and horticulture grown with modern agronomy and patient care.',
                'description' => 'Our crop fields combine tested seed, careful soil preparation and data-driven planning to deliver dependable yields. From staked yam ridges and cassava plots to cocoa groves and rice paddies, each crop is managed through its full season — planted, tended and harvested at the right moment.',
                'features' => [
                    'Cocoa, cassava, yam, maize, rice and horticulture',
                    'Soil-first agronomy and crop rotation',
                    'Season-long field planning and monitoring',
                ],
            ],
            [
                'id' => 'livestock',
                'number' => '02',
                'title' => 'Livestock & Animal Husbandry',
                'kicker' => 'Raised with care',
                'image' => 'assets/images/goat-herd.jpg',
                'image_alt' => 'A herd of goats grazing together',
                'contact_interest' => 'Livestock supply',
                'summary' => 'Goats, sheep and pigs raised with good housing, balanced feed and attentive health management.',
                'description' => 'Healthy animals are the foundation of a healthy farm. Our livestock units are built around clean housing, balanced feed and preventive health care. We raise goats, sheep and pigs for meat, breeding stock and local trade, with a firm commitment to animal welfare.',
                'features' => [
                    'Goat, sheep and pig production',
                    'Breeding, feeding and health management',
                    'Clean housing and welfare-first handling',
                ],
            ],
            [
                'id' => 'processing',
                'number' => '03',
                'title' => 'Agro-Processing & Value Addition',
                'kicker' => 'More from every harvest',
                'image' => 'assets/images/cocoa-beans.jpg',
                'image_alt' => 'Dried cocoa beans in a jute sack',
                'contact_interest' => 'Agro-processing',
                'summary' => 'Cleaning, drying, milling and packaging that turn raw produce into ready-for-market products.',
                'description' => 'We add value close to the farm — cleaning, drying, milling, sorting and packaging — so that produce keeps longer, travels better and earns more for everyone in the chain. Better handling after harvest means less waste and better prices for our farmers.',
                'features' => [
                    'Cleaning, drying, milling and sorting',
                    'Packaging for retail and bulk supply',
                    'Reduced post-harvest losses across the chain',
                ],
            ],
            [
                'id' => 'outgrowers',
                'number' => '04',
                'title' => 'Outgrower & Community Programmes',
                'kicker' => 'Growing together',
                'image' => 'assets/images/cocoa-harvest.jpg',
                'image_alt' => 'Farmers sorting freshly harvested cocoa pods',
                'contact_interest' => 'Outgrower partnership',
                'summary' => 'Training, inputs and market access for local farmers who share in the value they help create.',
                'description' => 'Ubuntu is at the heart of our outgrower programme. We work with smallholder farmers across our communities — supporting them with training, planting materials, field guidance and a dependable route to market. When our neighbours prosper, our farms do too.',
                'features' => [
                    'Training and field guidance for smallholders',
                    'Planting materials and input support',
                    'Aggregation and dependable market access',
                ],
            ],
            [
                'id' => 'supply',
                'number' => '05',
                'title' => 'Farm-to-Market Supply',
                'kicker' => 'From our fields to your table',
                'image' => 'assets/images/yam-storage.jpg',
                'image_alt' => 'Seed yams carefully stored on wooden racks',
                'contact_interest' => 'Fresh produce supply',
                'summary' => 'Bulk produce and fresh supplies for households, markets, hotels, processors and retailers.',
                'description' => 'We supply fresh and processed produce in dependable volumes — from tubers and grains to cocoa and livestock — to markets, hotels, retailers and processors. Our packing and storage practices are built around freshness, traceability and consistent quality.',
                'features' => [
                    'Bulk produce for markets and hospitality',
                    'Traceable, carefully handled supply',
                    'Reliable delivery and aggregation',
                ],
            ],
            [
                'id' => 'advisory',
                'number' => '06',
                'title' => 'Farm Advisory & Training',
                'kicker' => 'Knowledge that grows',
                'image' => 'assets/images/hero-yam-farm.jpg',
                'image_alt' => 'Farmers walking between rows of staked yam vines',
                'contact_interest' => 'Training & advisory',
                'summary' => 'Practical agronomy support, demonstration plots and training for the next generation of farmers.',
                'description' => 'We share what we learn. Our team offers practical advisory support, demonstration plots and hands-on training for young farmers, graduates and community groups. From soil preparation to animal care, we help turn farming knowledge into real results.',
                'features' => [
                    'Practical agronomy and livestock advisory',
                    'Demonstration plots and field days',
                    'Youth and graduate farmer training',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function practices(): array
    {
        return [
            [
                'title' => 'Soil-first agronomy',
                'summary' => 'Crop rotation, organic matter and thoughtful input use keep our fields healthy season after season.',
                'icon' => 'leaf',
            ],
            [
                'title' => 'Animal welfare',
                'summary' => 'Clean housing, balanced feed and preventive health care keep our livestock strong and comfortable.',
                'icon' => 'heart',
            ],
            [
                'title' => 'Post-harvest care',
                'summary' => 'Careful drying, sorting, storage and processing protect the value of every harvest.',
                'icon' => 'sun',
            ],
            [
                'title' => 'Market access',
                'summary' => 'Aggregation and dependable distribution connect our farmers and produce to real buyers.',
                'icon' => 'market',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function galleryPhotos(): array
    {
        return [
            ['src' => 'assets/images/hero-yam-farm.jpg', 'alt' => 'Farmers walking between rows of staked yam vines', 'category' => 'people', 'title' => 'In the yam fields'],
            ['src' => 'assets/images/cocoa-pods.jpg', 'alt' => 'Ripe cocoa pods growing on a tree', 'category' => 'crops', 'title' => 'Cocoa in season'],
            ['src' => 'assets/images/cocoa-pods-close.jpg', 'alt' => 'Golden cocoa pods clustered on a tree trunk', 'category' => 'crops', 'title' => 'Cocoa colours'],
            ['src' => 'assets/images/cocoa-harvest.jpg', 'alt' => 'Farmers sorting freshly harvested cocoa pods', 'category' => 'people', 'title' => 'Harvest day'],
            ['src' => 'assets/images/cocoa-beans.jpg', 'alt' => 'Dried cocoa beans in a jute sack', 'category' => 'crops', 'title' => 'Cocoa beans'],
            ['src' => 'assets/images/maize-cob.jpg', 'alt' => 'Fresh yellow maize cob on the plant', 'category' => 'crops', 'title' => 'Maize, ready to pick'],
            ['src' => 'assets/images/maize-field.jpg', 'alt' => 'Healthy maize field under an open sky', 'category' => 'crops', 'title' => 'Maize field'],
            ['src' => 'assets/images/rice-paddy.jpg', 'alt' => 'Young rice seedlings in paddy rows', 'category' => 'crops', 'title' => 'Rice paddy'],
            ['src' => 'assets/images/rice-field.jpg', 'alt' => 'A wide field of green rice', 'category' => 'crops', 'title' => 'Green rice'],
            ['src' => 'assets/images/rice-golden.jpg', 'alt' => 'Golden rice ready for harvest', 'category' => 'crops', 'title' => 'Golden harvest'],
            ['src' => 'assets/images/yam-barn.jpg', 'alt' => 'Yam tubers stacked in a traditional barn', 'category' => 'crops', 'title' => 'Yam barn'],
            ['src' => 'assets/images/yam-storage.jpg', 'alt' => 'Seed yams stored on wooden racks', 'category' => 'crops', 'title' => 'Seed yam store'],
            ['src' => 'assets/images/yam-barn-side.jpg', 'alt' => 'Yam storage under a thatched shelter', 'category' => 'crops', 'title' => 'Under the barn'],
            ['src' => 'assets/images/yam-field.jpg', 'alt' => 'Staked yam vines growing in red soil', 'category' => 'crops', 'title' => 'Yam vines'],
            ['src' => 'assets/images/goats.jpg', 'alt' => 'A small herd of goats on pasture', 'category' => 'livestock', 'title' => 'Goat herd'],
            ['src' => 'assets/images/goat-herd.jpg', 'alt' => 'A large herd of brown and white goats', 'category' => 'livestock', 'title' => 'Grazing herd'],
            ['src' => 'assets/images/sheep-pen.jpg', 'alt' => 'White sheep resting in a clean pen', 'category' => 'livestock', 'title' => 'Sheep pen'],
            ['src' => 'assets/images/dairy-goats.jpg', 'alt' => 'Dairy goats in a modern housing unit', 'category' => 'livestock', 'title' => 'Dairy unit'],
            ['src' => 'assets/images/piglets.jpg', 'alt' => 'Healthy piglets in a clean pen', 'category' => 'livestock', 'title' => 'Piglets'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function galleryCategories(): array
    {
        return [
            'all' => 'All photos',
            'crops' => 'Crops & harvest',
            'livestock' => 'Livestock',
            'people' => 'People & land',
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function galleryHighlights(): array
    {
        $wanted = [
            'assets/images/cocoa-pods-close.jpg',
            'assets/images/piglets.jpg',
            'assets/images/rice-paddy.jpg',
            'assets/images/cocoa-harvest.jpg',
            'assets/images/maize-cob.jpg',
            'assets/images/hero-yam-farm.jpg',
        ];

        return collect($this->galleryPhotos())
            ->filter(fn (array $photo): bool => in_array($photo['src'], $wanted, true))
            ->sortBy(fn (array $photo): int => array_search($photo['src'], $wanted, true))
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function team(): array
    {
        return [
            [
                'name' => 'Adamade Peter Adamade',
                'role' => 'Founder & Chief Executive Officer',
                'initials' => 'APA',
                'photo' => 'assets/images/team/peter-adamade.jpg',
                'bio' => 'Founder of JP Hexagon Services Ltd and the vision behind JP-Ubuntu Integrated Farms. A trained Computational Engineer and Petroleum Engineer, he leads the group with a belief in progressive synergies and service to humanity.',
                'email' => 'adamadepeter@jp-ubuntuintegratedfarms.com.ng',
                'phones' => ['+2348051394462', '+447551219796'],
                'tag' => 'Leadership',
            ],
            [
                'name' => 'Justin Ogah',
                'role' => 'Chief Financial Officer',
                'initials' => 'JO',
                'photo' => 'assets/images/team/justin-ogah.jpg',
                'bio' => 'A trained Business Administrator from Ronik Polytechnic, Lagos, and a passionate entrepreneur. He oversees the financial stewardship of the farms, keeping growth disciplined, transparent and built to last.',
                'email' => 'justinogah@jp-ubuntuintegratedfarms.com.ng',
                'phones' => ['+2348037709269'],
                'tag' => 'Finance',
            ],
            [
                'name' => 'Lukman Bello',
                'role' => 'Manager, JP-Ubuntu Integrated Farms',
                'initials' => 'LB',
                'photo' => 'assets/images/team/lukman-bello.jpg',
                'bio' => 'A trained Science Laboratory Scientist from IBB University of Agriculture, Niger State. A goal-driven team worker and a coordinated, honest personality, he leads day-to-day farm operations with a simple conviction: feeding Africa is possible.',
                'email' => 'lukmanbello@jp-ubuntuintegratedfarms.com.ng',
                'phones' => ['09162956760'],
                'tag' => 'Farm operations',
            ],
            [
                'name' => 'Adamade Emmanuel Esorkworbang',
                'role' => 'Company & Farms Secretary',
                'initials' => 'AEE',
                'photo' => 'assets/images/team/emmanuel-adamade.jpg',
                'bio' => 'Secretary of JP Hexagon Services Ltd and its farms. A law student at the University of Calabar with a keen interest in contract, constitutional and tort law, he keeps the company\'s records and agreements in good order.',
                'email' => 'adamadeemmanuel@jp-ubuntuintegratedfarms.com.ng',
                'phones' => ['08109485735', '08086036562'],
                'tag' => 'Governance',
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function contactInterests(): array
    {
        return [
            'Fresh produce supply',
            'Livestock supply',
            'Agro-processing',
            'Outgrower partnership',
            'Farm visit',
            'Training & advisory',
            'Other enquiry',
        ];
    }
}
