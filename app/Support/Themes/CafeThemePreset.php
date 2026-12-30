<?php

namespace App\Support\Themes;

use App\Models\BusinessSetting;
use Illuminate\Support\Str;

class CafeThemePreset
{
    public static function settings(string $nameEn, string $nameAr, string $locale = 'ar'): array
    {
        $base = BusinessSetting::defaultSettings();

        $base['default_locale'] = $locale;
        $base['theme'] = [
            'layout_key' => 'cafe',
            'logo_url' => null,
            'colors' => [
                'espresso' => '#0F172A',
                'cream' => '#F8FAFC',
                'caramel' => '#2563EB',
                'latte' => '#E2E8F0',
                'mocha' => '#334155',
                'accent' => '#0EA5E9',
            ],
            'font' => 'Instrument Sans',
            'font_ar' => 'Tajawal',
        ];

        $base['invoicing'] = array_merge($base['invoicing'] ?? [], [
            'default_document_type' => 'simplified',
        ]);

        $base['legal_entity'] = [
            'name_en' => $nameEn,
            'name_ar' => $nameAr,
            'vat_number' => '310122393500003',
            'cr_number' => '1010456789',
            'address' => 'Prince Sultan Road, Al Rawdah, Jeddah 23432, Kingdom of Saudi Arabia',
            'address_ar' => 'طريق الأمير سلطان، الروضة، جدة ٢٣٤٣٢، المملكة العربية السعودية',
        ];

        $base['content']['cafe'] = self::demoCafeContent($nameEn, $nameAr);

        return $base;
    }

    /**
     * @return array<string, mixed>
     */
    public static function demoCafeContent(string $nameEn, string $nameAr): array
    {
        $contactSlug = str_replace('-', '', Str::slug($nameEn));

        return [
            'tagline_en' => 'Smartphones, genuine accessories & expert mobile care',
            'tagline_ar' => 'أحدث الجوالات، الإكسسوارات الأصلية، وخدمات الصيانة المعتمدة',
            'about_en' => "{$nameEn} offers the latest smartphones, certified accessories, and reliable mobile repair services across the Kingdom with transparent pricing and official ZATCA e-invoicing.",
            'about_ar' => "تقدّم {$nameAr} أحدث الهواتف الذكية والإكسسوارات الأصلية وخدمات صيانة الجوالات الموثوقة في المملكة بأسعار واضحة وفواتير إلكترونية متوافقة مع هيئة الزكاة والضريبة والجمارك.",
            'hours' => [
                ['label_en' => 'Sat – Thu', 'label_ar' => 'السبت – الخميس', 'value_en' => '9:30 AM – 11:00 PM', 'value_ar' => '٩:٣٠ ص – ١١:٠٠ م'],
                ['label_en' => 'Friday', 'label_ar' => 'الجمعة', 'value_en' => '4:00 PM – 11:00 PM', 'value_ar' => '٤:٠٠ م – ١١:٠٠ م'],
            ],
            'location' => [
                'map_placeholder' => true,
                'lat' => 21.5433,
                'lng' => 39.1728,
            ],
            'contact' => [
                'phone' => '+966 12 600 8842',
                'email' => "sales@{$contactSlug}.sa",
                'instagram' => '@'.$contactSlug,
            ],
            'featured_menu' => [
                ['key' => 'iphone-16-pro', 'badge_en' => 'Flagship', 'badge_ar' => 'الأكثر طلباً'],
                ['key' => 'galaxy-s25-ultra', 'badge_en' => 'New Arrival', 'badge_ar' => 'وصل حديثاً'],
                ['key' => 'fast-charger-65w', 'badge_en' => 'Best Seller', 'badge_ar' => 'الأكثر مبيعاً'],
            ],
            'menu_categories' => [
                [
                    'slug' => 'smartphones',
                    'name_en' => 'Smartphones',
                    'name_ar' => 'الهواتف الذكية',
                    'items' => [
                        ['slug' => 'iphone-16-pro', 'name_en' => 'iPhone 16 Pro 256GB', 'name_ar' => 'آيفون 16 برو 256 جيجا', 'desc_en' => 'Official KSA warranty, sealed box', 'desc_ar' => 'ضمان حاسبات العرب / الوكيل الرسمي', 'price_sar' => 4699.00],
                        ['slug' => 'galaxy-s25-ultra', 'name_en' => 'Samsung Galaxy S25 Ultra 256GB', 'name_ar' => 'سامسونج جالاكسي S25 ألترا 256 جيجا', 'desc_en' => '5G, S-Pen included, 2-year warranty', 'desc_ar' => 'يدعم 5G، قلم S-Pen، ضمان سنتين', 'price_sar' => 4499.00],
                    ],
                ],
                [
                    'slug' => 'accessories',
                    'name_en' => 'Accessories',
                    'name_ar' => 'الإكسسوارات',
                    'items' => [
                        ['slug' => 'fast-charger-65w', 'name_en' => '65W GaN Fast Charger', 'name_ar' => 'شاحن سريع 65 واط GaN', 'desc_en' => 'USB-C PD fast charging adapter', 'desc_ar' => 'منفذ تايب سي شحن سريع وآمن', 'price_sar' => 115.00],
                        ['slug' => 'screen-protector', 'name_en' => 'Tempered Glass Screen Protector', 'name_ar' => 'حماية شاشة زجاج مقوى', 'desc_en' => 'Anti-scratch full coverage with install', 'desc_ar' => 'حماية كاملة ضد الخدش مع التركيب', 'price_sar' => 45.00],
                    ],
                ],
                [
                    'slug' => 'repairs',
                    'name_en' => 'Repair Services',
                    'name_ar' => 'خدمات الصيانة',
                    'items' => [
                        ['slug' => 'screen-replacement', 'name_en' => 'Screen Replacement', 'name_ar' => 'تغيير شاشة', 'desc_en' => 'Original-grade display replacement with warranty', 'desc_ar' => 'تغيير شاشة بجودة أصلية مع ضمان', 'price_sar' => 350.00],
                        ['slug' => 'battery-replacement', 'name_en' => 'Battery Replacement', 'name_ar' => 'تغيير بطارية', 'desc_en' => 'High-capacity battery with diagnostic check', 'desc_ar' => 'تغيير بطارية عالية الكفاءة مع فحص شامل', 'price_sar' => 180.00],
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     */
    public static function findMenuItem(array $content, string $key): ?array
    {
        foreach ($content['menu_categories'] ?? [] as $category) {
            foreach ($category['items'] ?? [] as $item) {
                if (($item['slug'] ?? '') === $key) {
                    return $item + ['category' => $category];
                }
            }
        }

        return null;
    }
}
