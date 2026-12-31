<?php

namespace Database\Seeders;

use App\Enums\ProductItemType;
use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSerial;
use Illuminate\Database\Seeder;

class MobileShopCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::query()->orderBy('id')->first();
        if ($branch === null) {
            $branch = Branch::query()->create([
                'code' => 'main',
                'name' => 'Main Showroom',
                'name_ar' => 'المعرض الرئيسي',
                'is_active' => true,
            ]);
        }

        $catalog = [
            [
                'category' => ['name_en' => 'Smartphones', 'name_ar' => 'الهواتف الذكية', 'icon_key' => 'grid', 'sort_order' => 1],
                'products' => [
                    ['sku' => 'IP16PM-256', 'name_en' => 'iPhone 16 Pro Max 256GB', 'name_ar' => 'آيفون 16 برو ماكس 256 جيجا', 'price_inc_vat' => 5499.00, 'cost' => 4400.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359100160001001', '359100160001002']],
                    ['sku' => 'IP16P-256', 'name_en' => 'iPhone 16 Pro 256GB', 'name_ar' => 'آيفون 16 برو 256 جيجا', 'price_inc_vat' => 4699.00, 'cost' => 3800.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359100160002001', '359100160002002']],
                    ['sku' => 'IP15-128', 'name_en' => 'iPhone 15 128GB', 'name_ar' => 'آيفون 15 128 جيجا', 'price_inc_vat' => 2999.00, 'cost' => 2400.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359100150003001', '359100150003002']],
                    ['sku' => 'SAM-S25U-256', 'name_en' => 'Samsung Galaxy S25 Ultra 256GB', 'name_ar' => 'سامسونج جالاكسي S25 ألترا 256 جيجا', 'price_inc_vat' => 4499.00, 'cost' => 3600.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359200250001001', '359200250001002']],
                    ['sku' => 'SAM-A55-256', 'name_en' => 'Samsung Galaxy A55 5G 256GB', 'name_ar' => 'سامسونج جالاكسي A55 5G 256 جيجا', 'price_inc_vat' => 1499.00, 'cost' => 1150.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359200550001001']],
                    ['sku' => 'XIA-RN14P-256', 'name_en' => 'Xiaomi Redmi Note 14 Pro 256GB', 'name_ar' => 'شاومي ريدمي نوت 14 برو 256 جيجا', 'price_inc_vat' => 1199.00, 'cost' => 920.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359300140001001']],
                    ['sku' => 'HON-X9C-256', 'name_en' => 'Honor X9c 5G 256GB', 'name_ar' => 'هونر X9c 5G 256 جيجا', 'price_inc_vat' => 1299.00, 'cost' => 990.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359400090001001']],
                ],
            ],
            [
                'category' => ['name_en' => 'Tablets & Watches', 'name_ar' => 'الأجهزة اللوحية والساعات', 'icon_key' => 'clock', 'sort_order' => 2],
                'products' => [
                    ['sku' => 'APL-AW10-46', 'name_en' => 'Apple Watch Series 10 46mm', 'name_ar' => 'ساعة أبل الإصدار 10 مقاس 46 ملم', 'price_inc_vat' => 1799.00, 'cost' => 1420.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359500100001001']],
                    ['sku' => 'APL-IPAD-AIR11', 'name_en' => 'iPad Air 11" M2 128GB Wi-Fi', 'name_ar' => 'آيباد إير 11 بوصة M2 128 جيجا', 'price_inc_vat' => 2599.00, 'cost' => 2100.00, 'type' => ProductItemType::Item, 'serialized' => true, 'serials' => ['359500110001001']],
                ],
            ],
            [
                'category' => ['name_en' => 'Chargers & Cables', 'name_ar' => 'الشواحن والكيابل', 'icon_key' => 'sparkles', 'sort_order' => 3],
                'products' => [
                    ['sku' => 'ACC-APL-20W', 'name_en' => 'Apple 20W USB-C Power Adapter', 'name_ar' => 'شاحن أبل الأصلي 20 واط تايب سي', 'price_inc_vat' => 99.00, 'cost' => 62.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'ACC-ANK-65W', 'name_en' => 'Anker 65W GaN Fast Charger', 'name_ar' => 'شاحن أنكر سريع 65 واط GaN', 'price_inc_vat' => 149.00, 'cost' => 95.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'ACC-CBL-CC15', 'name_en' => 'USB-C to USB-C Fast Cable 1.5m', 'name_ar' => 'كيبل تايب سي إلى تايب سي شحن سريع 1.5 متر', 'price_inc_vat' => 35.00, 'cost' => 14.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'ACC-CBL-CL10', 'name_en' => 'USB-C to Lightning Cable 1m', 'name_ar' => 'كيبل تايب سي إلى لايتنينج 1 متر', 'price_inc_vat' => 45.00, 'cost' => 18.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'ACC-ANK-PB20K', 'name_en' => 'Anker PowerCore 20000mAh Power Bank', 'name_ar' => 'بطارية متنقلة أنكر 20000 مللي أمبير', 'price_inc_vat' => 189.00, 'cost' => 120.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'ACC-CAR-45W', 'name_en' => 'Car Fast Charger Dual Port 45W', 'name_ar' => 'شاحن سيارة سريع منفذين 45 واط', 'price_inc_vat' => 59.00, 'cost' => 25.00, 'type' => ProductItemType::Part, 'serialized' => false],
                ],
            ],
            [
                'category' => ['name_en' => 'Audio & Earbuds', 'name_ar' => 'السماعات والصوتيات', 'icon_key' => 'sparkles', 'sort_order' => 4],
                'products' => [
                    ['sku' => 'AUD-AIRPODS-P2', 'name_en' => 'Apple AirPods Pro (2nd Gen) USB-C', 'name_ar' => 'سماعة أبل إيربودز برو الجيل الثاني', 'price_inc_vat' => 949.00, 'cost' => 760.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'AUD-SAM-BUDS3', 'name_en' => 'Samsung Galaxy Buds 3', 'name_ar' => 'سماعة سامسونج جالاكسي بودز 3', 'price_inc_vat' => 549.00, 'cost' => 410.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'AUD-ANK-R50I', 'name_en' => 'Anker Soundcore R50i Earbuds', 'name_ar' => 'سماعة أنكر ساوندكور R50i', 'price_inc_vat' => 99.00, 'cost' => 58.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'AUD-WIRE-USBC', 'name_en' => 'Wired USB-C Earphones', 'name_ar' => 'سماعة سلكية منفذ تايب سي', 'price_inc_vat' => 35.00, 'cost' => 12.00, 'type' => ProductItemType::Part, 'serialized' => false],
                ],
            ],
            [
                'category' => ['name_en' => 'Cases & Protection', 'name_ar' => 'الكفرات وحماية الشاشة', 'icon_key' => 'grid', 'sort_order' => 5],
                'products' => [
                    ['sku' => 'PRO-CASE-MAG', 'name_en' => 'Clear MagSafe Shockproof Case', 'name_ar' => 'كفر شفاف مقاوم للصدمات ماق سيف', 'price_inc_vat' => 55.00, 'cost' => 18.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'PRO-CASE-SIL', 'name_en' => 'Silicone Matte Case', 'name_ar' => 'كفر سيليكون ناعم', 'price_inc_vat' => 40.00, 'cost' => 12.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'PRO-GLASS-HD', 'name_en' => 'Tempered Glass Screen Protector', 'name_ar' => 'حماية شاشة زجاج مقوى', 'price_inc_vat' => 35.00, 'cost' => 8.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'PRO-GLASS-PRV', 'name_en' => 'Privacy Screen Protector', 'name_ar' => 'حماية شاشة ضد التجسس', 'price_inc_vat' => 50.00, 'cost' => 14.00, 'type' => ProductItemType::Part, 'serialized' => false],
                    ['sku' => 'PRO-LENS-RING', 'name_en' => 'Camera Lens Protector Ring', 'name_ar' => 'حماية عدسات الكاميرا', 'price_inc_vat' => 30.00, 'cost' => 7.00, 'type' => ProductItemType::Part, 'serialized' => false],
                ],
            ],
            [
                'category' => ['name_en' => 'Repair Services', 'name_ar' => 'خدمات الصيانة', 'icon_key' => 'wrench', 'sort_order' => 6],
                'products' => [
                    ['sku' => 'SRV-SCR-REP', 'name_en' => 'Screen Replacement', 'name_ar' => 'تغيير شاشة', 'price_inc_vat' => 350.00, 'cost' => 180.00, 'type' => ProductItemType::Service, 'serialized' => false],
                    ['sku' => 'SRV-BAT-REP', 'name_en' => 'Battery Replacement', 'name_ar' => 'تغيير بطارية', 'price_inc_vat' => 180.00, 'cost' => 75.00, 'type' => ProductItemType::Service, 'serialized' => false],
                    ['sku' => 'SRV-CHG-PORT', 'name_en' => 'Charging Port Repair', 'name_ar' => 'إصلاح منفذ الشحن', 'price_inc_vat' => 150.00, 'cost' => 50.00, 'type' => ProductItemType::Service, 'serialized' => false],
                    ['sku' => 'SRV-SW-DATA', 'name_en' => 'Software & Data Transfer', 'name_ar' => 'برمجة ونقل بيانات', 'price_inc_vat' => 75.00, 'cost' => 0.00, 'type' => ProductItemType::Service, 'serialized' => false],
                ],
            ],
        ];

        $sortOrder = 1;
        foreach ($catalog as $group) {
            $category = ProductCategory::query()->firstOrCreate(
                [
                    'branch_id' => $branch->id,
                    'name_en' => $group['category']['name_en'],
                ],
                [
                    'name_ar' => $group['category']['name_ar'],
                    'icon_key' => $group['category']['icon_key'],
                    'sort_order' => $group['category']['sort_order'],
                    'is_active' => true,
                ],
            );

            foreach ($group['products'] as $item) {
                $priceExVat = round($item['price_inc_vat'] / 1.15, 4);

                $product = Product::query()->updateOrCreate(
                    [
                        'branch_id' => $branch->id,
                        'sku' => $item['sku'],
                    ],
                    [
                        'product_category_id' => $category->id,
                        'item_type' => $item['type'],
                        'is_serialized' => $item['serialized'],
                        'name_en' => $item['name_en'],
                        'name_ar' => $item['name_ar'],
                        'price_ex_vat' => $priceExVat,
                        'cost_per_unit' => $item['cost'],
                        'vat_rate' => 15.00,
                        'sort_order' => $sortOrder++,
                        'is_active' => true,
                        'show_on_homepage' => false,
                        'show_on_menu' => true,
                    ],
                );

                foreach ($item['serials'] ?? [] as $serialNumber) {
                    ProductSerial::query()->firstOrCreate(
                        ['serial_number' => $serialNumber],
                        [
                            'product_id' => $product->id,
                            'branch_id' => $branch->id,
                            'cost_price' => $item['cost'],
                            'status' => ProductSerial::STATUS_IN_STOCK,
                        ],
                    );
                }
            }
        }
    }
}
