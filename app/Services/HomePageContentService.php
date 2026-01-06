<?php

namespace App\Services;

use App\Models\HomePageSection;
use InvalidArgumentException;

class HomePageContentService
{
    /**
     * Fetch sections with defaults merged in. Missing sections are persisted.
     */
    public function getSections(): array
    {
        $defaults = $this->defaults();
        $stored = HomePageSection::whereIn('section', array_keys($defaults))
            ->get()
            ->keyBy('section');

        $sections = [];

        foreach ($defaults as $name => $defaultContent) {
            $content = $stored[$name]->content ?? [];
            $merged = array_replace_recursive($defaultContent, $content ?? []);

            $record = $stored[$name] ?? new HomePageSection(['section' => $name]);
            $record->content = $merged;

            if (!$record->exists || $record->isDirty('content')) {
                $record->section = $name;
                $record->save();
            }

            $sections[$name] = $record->content;
        }

        return $sections;
    }

    /**
     * Update or create a section with supplied content.
     */
    public function save(string $section, array $content): HomePageSection
    {
        $defaults = $this->defaults();

        if (!array_key_exists($section, $defaults)) {
            throw new InvalidArgumentException("Unknown home page section [{$section}]");
        }

        $payload = array_replace_recursive($defaults[$section], $content);

        return HomePageSection::updateOrCreate(
            ['section' => $section],
            ['content' => $payload]
        );
    }

    /**
     * Default content for each section of the landing page.
     */
    public function defaults(): array
    {
        return [
            'hero' => [
                'title' => 'Find Your Perfect Stay in Japan',
                'subtitle' => 'Discover handpicked homes and private retreats across Japan’s most iconic destinations.',
                'search' => [
                    'where_placeholder' => 'Search destinations',
                    'check_in_placeholder' => 'Add Dates',
                    'check_out_placeholder' => 'Add Dates',
                    'guests_placeholder' => 'Add Guests',
                    'submit_label' => 'Search Your Stay',
                    'action' => '/search',
                ],
            ],
            'highlights' => [
                'title' => 'Escape Ordinary Across Japan',
                'subtitle' => 'Discover hand-picked villas and heritage homes across Japan’s most breathtaking regions—from snow-capped mountains to serene hot-spring towns—for an unforgettable stay.',
                'items' => [
                    [
                        'title' => 'Kyoto Machiya Retreat',
                        'location' => 'Kyoto, Japan',
                        'description' => 'Classic wooden townhouse with tatami interiors, steps from Gion.',
                        'image' => 'assets/images/Kyoto.png',
                        'rating' => '5.0',
                        'link' => '#',
                    ],
                    [
                        'title' => 'Hakone Onsen Villa',
                        'location' => 'Hakone, Kanagawa',
                        'description' => 'Hillside villa with private hot-spring bath and Fuji views.',
                        'image' => 'assets/images/caption.png',
                        'rating' => '4.8',
                        'link' => '#',
                    ],
                    [
                        'title' => 'Niseko Alpine Chalet',
                        'location' => 'Hokkaido, Japan',
                        'description' => 'Ski-in chalet featuring panoramic windows and cozy fireplace.',
                        'image' => 'assets/images/nesik.png',
                        'rating' => '4.9',
                        'link' => '#',
                    ],
                ],
            ],
            'signature_villas' => [
                'title' => 'Signature Villas of Japan',
                'subtitle' => 'Discover private estates and architectural gems across Japan—each with serene surroundings and luxurious amenities for an unforgettable stay.',
                'cta' => [
                    'label' => 'Explore More',
                    'link' => '#',
                ],
                'items' => [
                    [
                        'title' => 'Fuji Serenity Villa',
                        'location' => 'Yamanashi, Japan – 6 Bedroom Private Onsen',
                        'description' => 'Glass-walled retreat with direct Mount Fuji views and a natural hot-spring pool.',
                        'price' => '¥42,500',
                        'link' => '#',
                        'image' => 'assets/images/sign-villa-1.png',
                    ],
                    [
                        'title' => 'Kyoto Riverside Pavilion',
                        'location' => 'Kyoto, Japan – 4 Bedroom · Private Garden',
                        'description' => 'Elegant machiya-style villa beside the Kamo River, featuring tatami interiors and a secluded zen courtyard.',
                        'price' => '¥32,000',
                        'link' => '#',
                        'image' => 'assets/images/sign-villa-2.png',
                    ],
                ],
            ],
            'beyond' => [
                'title' => 'We Go Beyond Just Renting Villas',
                'subtitle' => 'Why guests love staying with us.',
                'subheading_title' => 'Start Your Journey Today',
                'subheading_text' => 'Have questions? Email us or fill out the form - we\'re here to help plan your ideal getaway.',
                'cta' => [
                    'label' => 'Explore More',
                    'link' => '#',
                ],
                'features' => [
                    [
                        'title' => 'Handpicked Luxury',
                        'description' => 'Every villa is carefully selected for style, quality, and location to ensure an exceptional stay.',
                    ],
                    [
                        'title' => 'Personalized Service',
                        'description' => 'Our team is available to assist you with tailored recommendations and support.',
                    ],
                    [
                        'title' => 'Authentic Experiences',
                        'description' => 'Enjoy locally-inspired stays with trusted hosts and curated activities that bring destinations to life.',
                    ],
                ],
                'image' => 'assets/images/bgRent.png',
            ],
            'spotlight' => [
                'title' => 'Seasonal Spotlight: Japan Getaways',
                'subtitle' => 'Explore our most sought-after Japanese stays of the season—handpicked for their scenery, style, and rave guest reviews. Reserve your favourite before it’s gone.',
                'items' => [
                    [
                        'title' => 'Kyoto Autumn Villa',
                        'location' => 'Yamanashi, Japan – 6 Bedroom Private Onsen',
                        'description' => 'Elegant machiya-style retreat framed by fiery maple leaves.',
                        'price' => '¥24,000',
                        'link' => '#',
                        'image' => 'assets/images/kyoto-villa-1.svg',
                    ],
                    [
                        'title' => 'Kyoto Autumn Villa',
                        'location' => 'Yamanashi, Japan – 6 Bedroom Private Onsen',
                        'description' => 'Elegant machiya-style retreat framed by fiery maple leaves.',
                        'price' => '¥24,000',
                        'link' => '#',
                        'image' => 'assets/images/kyoto-villa-2.svg',
                    ],
                ],
            ],
            'local_stays' => [
                'title' => 'Stay With Locals, Live Like a Local',
                'subtitle' => 'Discover authentic Japanese hospitality with these hand-picked homestays where friendly hosts share their culture, cuisine, and neighbourhood secrets.',
                'items' => [
                    [
                        'title' => 'Kyoto Tea House Stay',
                        'description' => 'Traditional machiya hosted by a tea-ceremony family.',
                        'price' => '¥18,000',
                        'link' => '#',
                        'image' => 'assets/images/tea-house.svg',
                    ],
                    [
                        'title' => 'Hokkaido Farmhouse Escape',
                        'description' => 'Cozy countryside home with a friendly farming couple.',
                        'price' => '¥15,000',
                        'link' => '#',
                        'image' => 'assets/images/farmhouse.svg',
                    ],
                    [
                        'title' => 'Tokyo Artist Loft',
                        'description' => 'Modern loft in a quiet Shitamachi district hosted by local artists.',
                        'price' => '¥14,000',
                        'link' => '#',
                        'image' => 'assets/images/loft.svg',
                    ],
                ],
            ],
            'testimonials' => [
                'title' => 'What Our Guests Are Saying',
                'items' => [
                    [
                        'headline' => 'Amazing Family Getaway',
                        'rating' => 5,
                        'quote' => '"Our family loved every moment at the Alpine Nest villa. The views were breathtaking, the house was spotless, and the kids enjoyed the spacious garden. Highly recommend!"',
                        'guest_name' => 'Emma Larson',
                        'avatar' => 'assets/images/feedback-user.png',
                    ],
                    [
                        'headline' => 'Amazing Family Getaway',
                        'rating' => 5,
                        'quote' => '"Our family loved every moment at the Alpine Nest villa. The views were breathtaking, the house was spotless, and the kids enjoyed the spacious garden. Highly recommend!"',
                        'guest_name' => 'Emma Larson',
                        'avatar' => 'assets/images/feedback-user.png',
                    ],
                    [
                        'headline' => 'Amazing Family Getaway',
                        'rating' => 5,
                        'quote' => '"Our family loved every moment at the Alpine Nest villa. The views were breathtaking, the house was spotless, and the kids enjoyed the spacious garden. Highly recommend!"',
                        'guest_name' => 'Emma Larson',
                        'avatar' => 'assets/images/feedback-user.png',
                    ],
                ],
            ],
        ];
    }
}
