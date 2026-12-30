<?php

namespace App\Support\Themes;

/**
 * Polished go-live demo storefront content for tenant slug {@see fancy-coffee}.
 */
class FancyCoffeeBrandContent
{
    public const SLUG = 'fancy-coffee';

    /**
     * @return array<string, mixed>
     */
    public static function cafeContent(): array
    {
        $base = CafeThemePreset::demoCafeContent('Haybat Siham Trading Est.', 'مؤسسة هيبة سهام التجارية');

        $base['sales_demo'] = false;

        $base['tagline_en'] = 'Smartphones, genuine accessories & expert mobile care.';
        $base['tagline_ar'] = 'أحدث الجوالات، الإكسسوارات الأصلية، وخدمات الصيانة المعتمدة.';

        $base['location_badge_en'] = 'Kingdom of Saudi Arabia';
        $base['location_badge_ar'] = 'المملكة العربية السعودية';

        $base['about_en'] = 'Haybat Siham Trading Est. is a Saudi mobile shop specializing in the latest smartphones, certified accessories, and fast, reliable device repairs—backed by transparent pricing and ZATCA-compliant e-invoicing.';
        $base['about_ar'] = 'مؤسسة هيبة سهام التجارية متجر سعودي متخصص في أحدث الهواتف الذكية والإكسسوارات الأصلية وخدمات الصيانة السريعة والموثوقة، بأسعار واضحة وفواتير إلكترونية متوافقة مع هيئة الزكاة والضريبة والجمارك.';

        $base['highlights'] = [
            [
                'value_en' => '100%',
                'value_ar' => '١٠٠٪',
                'label_en' => 'Genuine devices',
                'label_ar' => 'أجهزة أصلية',
            ],
            [
                'value_en' => 'ZATCA',
                'value_ar' => 'فاتورة',
                'label_en' => 'E-invoicing ready',
                'label_ar' => 'متوافق مع الزكاة',
            ],
            [
                'value_en' => 'Fast',
                'value_ar' => 'سريعة',
                'label_en' => 'Mobile repairs',
                'label_ar' => 'صيانة فورية',
            ],
        ];

        $base['media'] = [
            'hero' => FancyCoffeeImageCatalog::path('hero'),
            'about' => FancyCoffeeImageCatalog::path('about'),
            'visit' => FancyCoffeeImageCatalog::path('visit'),
        ];

        $base['location'] = [
            'map_placeholder' => false,
            'lat' => 21.5433,
            'lng' => 39.1728,
            'image' => FancyCoffeeImageCatalog::path('visit'),
            'note_en' => 'Smartphones · Original Accessories · Express Repair Service',
            'note_ar' => 'هواتف ذكية · إكسسوارات أصلية · صيانة فورية',
        ];

        $base['contact'] = [
            'phone' => '+966 12 655 0100',
            'whatsapp' => '+966 55 010 4422',
            'email' => 'sales@zatkora.com',
            'instagram' => '@haybatsiham',
        ];

        $base['hours'] = [
            [
                'label_en' => 'Sat – Thu',
                'label_ar' => 'السبت – الخميس',
                'value_en' => '9:30 AM – 11:00 PM',
                'value_ar' => '٩:٣٠ ص – ١١:٠٠ م',
            ],
            [
                'label_en' => 'Friday',
                'label_ar' => 'الجمعة',
                'value_en' => '4:00 PM – 11:00 PM',
                'value_ar' => '٤:٠٠ م – ١١:٠٠ م',
            ],
        ];

        $base['gallery'] = FancyCoffeeImageCatalog::defaultGallery();
        $base['branches'] = FancyCoffeeImageCatalog::defaultBranches();

        $base = self::attachMenuImages($base);

        return FancyCoffeeImageCatalog::enrichContent($base);
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private static function attachMenuImages(array $content): array
    {
        foreach (FancyCoffeeImageCatalog::menuItemFiles() as $slug => $file) {
            $path = FancyCoffeeImageCatalog::path($file);
            foreach ($content['menu_categories'] ?? [] as $ci => $category) {
                foreach ($category['items'] ?? [] as $ii => $item) {
                    if (($item['slug'] ?? '') === $slug) {
                        $content['menu_categories'][$ci]['items'][$ii]['image'] = $path;
                    }
                }
            }
        }

        return $content;
    }

    /**
     * @return array<string, mixed>
     */
    public static function tenantSettings(): array
    {
        $settings = CafeThemePreset::settings('Haybat Siham Trading Est.', 'مؤسسة هيبة سهام التجارية', 'ar');
        $settings['default_locale'] = 'ar';
        $settings['theme']['logo_url'] = 'images/mobile-shop-logo.svg';
        $settings['legal_entity']['address'] = 'Al Rawdah, Prince Sultan Rd., Jeddah 23432, Saudi Arabia';
        $settings['legal_entity']['address_ar'] = 'الروضة، طريق الأمير سلطان، جدة ٢٣٤٣٢، المملكة العربية السعودية';
        $settings['content']['cafe'] = self::cafeContent();

        return $settings;
    }
}
